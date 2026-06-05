<?php

declare(strict_types=1);

/**
 * Generates Forum and Market PHP clients from OpenAPI specs.
 *
 * Schema resolution order:
 *  1. openapi/{name}.json in the project root
 *  2. Official upstream URL (AS7RIDENIED/LOLZTEAM)
 *
 * Requirements: PHP 8.1+, Java (JRE 11+).
 * Usage: php bin/generate.php
 */

$rootDir = dirname(__DIR__);
$binDir = __DIR__;
$openapiDir = $rootDir . '/openapi';
$generatorVersion = '7.2.0';
$jarPath = $binDir . '/openapi-generator-cli.jar';

$schemas = [
    'Market' => [
        'local' => $openapiDir . '/market.json',
        'remote' => 'https://raw.githubusercontent.com/AS7RIDENIED/LOLZTEAM/main/Official%20Documentation/market.json',
    ],
    'Forum' => [
        'local' => $openapiDir . '/forum.json',
        'remote' => 'https://raw.githubusercontent.com/AS7RIDENIED/LOLZTEAM/main/Official%20Documentation/forum.json',
    ],
];

if (!is_dir($binDir) && !mkdir($binDir, 0755, true) && !is_dir($binDir)) {
    fwrite(STDERR, "Cannot create bin directory.\n");
    exit(1);
}

if (!file_exists($jarPath)) {
    echo "Downloading OpenAPI Generator {$generatorVersion}...\n";
    $jarUrl = "https://repo1.maven.org/maven2/org/openapitools/openapi-generator-cli/{$generatorVersion}/openapi-generator-cli-{$generatorVersion}.jar";
    $jarBytes = file_get_contents($jarUrl);
    if ($jarBytes === false) {
        fwrite(STDERR, "Failed to download openapi-generator-cli.jar\n");
        exit(1);
    }
    file_put_contents($jarPath, $jarBytes);
}

foreach ($schemas as $name => $sources) {
    echo "Processing {$name} API...\n";

    $jsonPath = resolveSchemaPath($name, $sources);
    if ($jsonPath === null) {
        fwrite(STDERR, "No schema found for {$name}.\n");
        exit(1);
    }

    echo "Using schema: {$jsonPath}\n";

    $outputDir = $rootDir . "/src/{$name}";
    $inputPath = str_replace('\\', '/', realpath($jsonPath) ?: $jsonPath);
    $outputPath = str_replace('\\', '/', $outputDir);

    $command = sprintf(
        'java -jar %s generate -i %s -g php -o %s ' .
        '--invoker-package Lolzteam\\%s ' .
        '--api-package Api ' .
        '--model-package Models ' .
        '--skip-validate-spec ' .
        '--additional-properties=phpVersion=8.1,variableNamingConvention=camelCase',
        escapeshellarg($jarPath),
        escapeshellarg($inputPath),
        escapeshellarg($outputPath),
        $name
    );

    echo "Running generation for {$name}...\n";
    passthru($command, $returnVar);

    if ($returnVar !== 0) {
        fwrite(STDERR, "Error generating {$name} API (exit code {$returnVar}).\n");
        exit(1);
    }

    cleanupGeneratorArtifacts($outputDir);

    echo "Fixing parameter conflicts in {$name} API...\n";
    $fixed = fixParameterConflicts($outputDir);
    echo "Fixed {$fixed} method(s) with duplicate parameter names.\n\n";

    echo "{$name} API successfully generated.\n\n";
}

echo "All APIs generated successfully.\n";

/**
 * Fixes duplicate parameter names in generated API files.
 *
 * OpenAPI Generator adds `string $contentType = self::contentTypes['method'][0]`
 * as the last parameter of every method, but if the API spec also has a parameter
 * named `contentType`, this causes a PHP Fatal error.
 *
 * This function renames the generator-added HTTP header param to $httpContentType.
 */
function fixParameterConflicts(string $outputDir): int
{
    $apiDir = $outputDir . '/lib/Api';
    if (!is_dir($apiDir)) {
        return 0;
    }

    $totalFixed = 0;

    foreach (glob($apiDir . '/*.php') ?: [] as $file) {
        $content = file_get_contents($file);
        $original = $content;
        $fileFixed = 0;


        $content = preg_replace_callback(
            // Захватываем сигнатуру функции (до открывающей скобки тела)
            '/([ \t]*public function (\w+)\s*\()([^)]+)(\)\s*\n\s*\{)(.*?)(\n[ \t]*\})/s',
            function (array $m) use (&$fileFixed): string {
                [, $funcPrefix, $funcName, $params, $openBrace, $body, $closeBrace] = $m;

                if (substr_count($params, '$contentType') <= 1) {
                    return $m[0];
                }

                $generatorParamPattern = 'string $contentType = self::contentTypes';
                $lastPos = strrpos($params, $generatorParamPattern);

                if ($lastPos === false) {
                    return $m[0];
                }

                $params = substr($params, 0, $lastPos)
                    . 'string $httpContentType = self::contentTypes'
                    . substr($params, $lastPos + strlen($generatorParamPattern));

                $withHttpInfoCall = $funcName . 'WithHttpInfo';
                if (str_contains($body, $withHttpInfoCall)) {
                    $body = preg_replace_callback(
                        '/(' . preg_quote($withHttpInfoCall, '/') . '\s*\()([^)]+)(\))/',
                        function (array $cm): string {
                            $callArgs = $cm[2];
                            $lastArgPos = strrpos($callArgs, '$contentType');
                            if ($lastArgPos === false) {
                                return $cm[0];
                            }
                            $callArgs = substr($callArgs, 0, $lastArgPos)
                                . '$httpContentType'
                                . substr($callArgs, $lastArgPos + strlen('$contentType'));
                            return $cm[1] . $callArgs . $cm[3];
                        },
                        $body
                    );
                }

                $fileFixed++;
                return $funcPrefix . $params . $openBrace . $body . $closeBrace;
            },
            $content
        );

        if ($content !== $original) {
            file_put_contents($file, $content);
            $totalFixed += $fileFixed;
            echo "  Fixed " . basename($file) . " ({$fileFixed} method(s))\n";
        }
    }

    return $totalFixed;
}

/**
 * @param array{local: string, remote: string} $sources
 */
function resolveSchemaPath(string $name, array $sources): ?string
{
    if (is_file($sources['local'])) {
        return $sources['local'];
    }

    echo "Local openapi/{$name}.json not found, downloading upstream...\n";
    $tempPath = dirname(__DIR__) . "/bin/{$name}.json";
    $schemaBytes = file_get_contents($sources['remote']);
    if ($schemaBytes === false) {
        return null;
    }
    file_put_contents($tempPath, $schemaBytes);

    return $tempPath;
}

function cleanupGeneratorArtifacts(string $outputDir): void
{
    $pathsToRemove = [
        "{$outputDir}/test",
        "{$outputDir}/docs",
        "{$outputDir}/composer.json",
        "{$outputDir}/phpunit.xml.dist",
        "{$outputDir}/.travis.yml",
        "{$outputDir}/.php-cs-fixer.dist.php",
        "{$outputDir}/git_push.sh",
        "{$outputDir}/README.md",
    ];

    foreach (glob("{$outputDir}/.openapi-generator*") ?: [] as $metaFile) {
        $pathsToRemove[] = $metaFile;
    }

    foreach ($pathsToRemove as $path) {
        removePath($path);
    }
}

function removePath(string $path): void
{
    if (!file_exists($path)) {
        return;
    }

    if (is_file($path) || is_link($path)) {
        unlink($path);
        return;
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );

    foreach ($iterator as $item) {
        if ($item->isDir()) {
            rmdir($item->getPathname());
        } else {
            unlink($item->getPathname());
        }
    }

    rmdir($path);
}
