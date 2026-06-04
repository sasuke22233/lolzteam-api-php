<?php

declare(strict_types=1);

namespace Lolzteam\Core;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\HandlerStack;
use GuzzleRetry\GuzzleRetryMiddleware;

final class ApiClientFactory
{
    /**
     * HTTP client with automatic retries on 429, 502, and 503.
     *
     * When using generated API classes, set the token via
     * Configuration::setAccessToken() (MarketClient / ForumClient do this for you).
     * The optional $apiToken parameter is only for standalone Guzzle usage.
     */
    public static function create(
        ?string $proxy = null,
        ?string $apiToken = null,
        float $timeout = 30.0,
        int $maxRetryAttempts = 5,
    ): ClientInterface {
        $stack = HandlerStack::create();
        $stack->push(GuzzleRetryMiddleware::factory([
            'retry_enabled' => true,
            'max_retry_attempts' => $maxRetryAttempts,
            'retry_on_status' => [429, 502, 503],
            'default_retry_multiplier' => 1.5,
        ]));

        $config = [
            'handler' => $stack,
            'timeout' => $timeout,
            'headers' => [
                'Accept' => 'application/json',
            ],
        ];

        if ($proxy !== null) {
            $config['proxy'] = $proxy;
        }

        if ($apiToken !== null) {
            $config['headers']['Authorization'] = 'Bearer ' . $apiToken;
        }

        return new Client($config);
    }
}
