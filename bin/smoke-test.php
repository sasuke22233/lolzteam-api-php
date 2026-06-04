<?php

declare(strict_types=1);

/**
 * Smoke test: autoload, client wiring, live API calls.
 *
 * Usage:
 *   php bin/smoke-test.php
 *   LZT_TOKEN=xxx php bin/smoke-test.php
 *   SMOKE_OFFLINE=1 php bin/smoke-test.php   # skip HTTP checks
 */

require dirname(__DIR__) . '/vendor/autoload.php';

use GuzzleHttp\Client;
use Lolzteam\Core\ClientOptions;
use Lolzteam\Forum\ForumClient;
use Lolzteam\Market\MarketClient;

$token = getenv('LZT_TOKEN') ?: getenv('LZT_MARKET_TOKEN') ?: null;
$offline = filter_var(getenv('SMOKE_OFFLINE') ?: '0', FILTER_VALIDATE_BOOLEAN);
$passed = 0;
$failed = 0;
$skipped = 0;

function ok(string $message): void
{
    global $passed;
    $passed++;
    echo "[OK] {$message}\n";
}

function fail(string $message, ?Throwable $e = null): void
{
    global $failed;
    $failed++;
    echo "[FAIL] {$message}\n";
    if ($e !== null) {
        echo '       ' . $e->getMessage() . "\n";
    }
}

function skip(string $message): void
{
    global $skipped;
    $skipped++;
    echo "[SKIP] {$message}\n";
}

function hostReachable(string $baseUrl, int $timeoutSeconds = 8): bool
{
    try {
        $client = new Client(['timeout' => $timeoutSeconds]);
        $response = $client->request('GET', rtrim($baseUrl, '/') . '/', [
            'http_errors' => false,
        ]);

        return $response->getStatusCode() > 0;
    } catch (Throwable) {
        return false;
    }
}

echo "=== Lolzteam API PHP smoke test ===\n\n";

try {
    new MarketClient();
    ok('MarketClient instantiates');
} catch (Throwable $e) {
    fail('MarketClient instantiates', $e);
}

try {
    new ForumClient();
    ok('ForumClient instantiates');
} catch (Throwable $e) {
    fail('ForumClient instantiates', $e);
}

if ($offline) {
    skip('HTTP checks (SMOKE_OFFLINE=1)');
    echo "\n=== Result: {$passed} passed, {$failed} failed, {$skipped} skipped ===\n";
    exit($failed > 0 ? 1 : 0);
}

// Forum — api.lolz.live is reachable from most networks
$forumHost = 'https://api.lolz.live';
if (!hostReachable($forumHost)) {
    skip("Forum API unreachable at {$forumHost}");
} else {
    $forum = new ForumClient(new ClientOptions(accessToken: $token, host: $forumHost));
    try {
        [, $status] = $forum->categories()->categoriesListWithHttpInfo();
        if ($status >= 200 && $status < 300) {
            ok("Forum categoriesList() HTTP {$status}");
        } elseif (in_array($status, [401, 403], true) && $token === null) {
            ok("Forum categoriesList() HTTP {$status} (auth required, API reachable)");
        } else {
            fail("Forum categoriesList() unexpected HTTP {$status}");
        }
    } catch (Throwable $e) {
        if ($token === null && str_contains($e->getMessage(), '401')) {
            ok('Forum categoriesList() HTTP 401 (auth required, API reachable)');
        } else {
            fail('Forum categoriesList() request', $e);
        }
    }
}

// Market — try alternative hosts (prod may be blocked regionally)
$marketHosts = ['https://api.lzt.market', 'https://prod-api.lzt.market'];
$marketHost = null;
foreach ($marketHosts as $candidate) {
    if (hostReachable($candidate)) {
        $marketHost = $candidate;
        break;
    }
}

if ($marketHost === null) {
    skip('Market API unreachable (api.lzt.market / prod-api.lzt.market) — network or regional block');
} else {
    $market = new MarketClient(new ClientOptions(accessToken: $token, host: $marketHost));
    try {
        [, $status] = $market->categorySearch()->categoryAllWithHttpInfo(page: 1);
        if ($status >= 200 && $status < 300) {
            ok("Market categoryAll() HTTP {$status} via {$marketHost}");
        } elseif (in_array($status, [401, 403], true) && $token === null) {
            ok("Market categoryAll() HTTP {$status} via {$marketHost} (auth required)");
        } else {
            fail("Market categoryAll() unexpected HTTP {$status}");
        }
    } catch (Throwable $e) {
        if ($token === null && (str_contains($e->getMessage(), '401') || str_contains($e->getMessage(), '403'))) {
            ok("Market categoryAll() auth required via {$marketHost}");
        } else {
            fail('Market categoryAll() request', $e);
        }
    }
}

if ($token !== null) {
    echo "\nToken provided — authenticated checks enabled.\n";
} else {
    echo "\nNo LZT_TOKEN — auth-gated endpoints may return 401/403.\n";
}

echo "\n=== Result: {$passed} passed, {$failed} failed, {$skipped} skipped ===\n";
exit($failed > 0 ? 1 : 0);
