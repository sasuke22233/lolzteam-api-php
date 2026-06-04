<?php

declare(strict_types=1);

namespace Lolzteam\Core;

final class ClientOptions
{
    public function __construct(
        public ?string $accessToken = null,
        public ?string $proxy = null,
        public int $hostIndex = 0,
        public ?string $host = null,
        public float $timeout = 30.0,
        public int $maxRetryAttempts = 5,
    ) {
    }
}
