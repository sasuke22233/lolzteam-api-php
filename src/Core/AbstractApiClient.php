<?php

declare(strict_types=1);

namespace Lolzteam\Core;

use GuzzleHttp\ClientInterface;

abstract class AbstractApiClient
{
    protected object $config;

    protected ClientInterface $httpClient;

    protected int $hostIndex;

    /** @var array<string, object> */
    private array $apiCache = [];

    public function __construct(ClientOptions $options, string $configurationClass)
    {
        $this->config = new $configurationClass();
        $this->hostIndex = $options->hostIndex;

        if ($options->accessToken !== null) {
            $this->config->setAccessToken($options->accessToken);
        }

        if ($options->host !== null) {
            $this->config->setHost($options->host);
        }

        $this->httpClient = ApiClientFactory::create(
            proxy: $options->proxy,
            timeout: $options->timeout,
            maxRetryAttempts: $options->maxRetryAttempts,
        );
    }

    public function getConfig(): object
    {
        return $this->config;
    }

    public function getHttpClient(): ClientInterface
    {
        return $this->httpClient;
    }

    /**
     * @template T of object
     * @param class-string<T> $apiClass
     * @return T
     */
    protected function api(string $apiClass): object
    {
        if (!isset($this->apiCache[$apiClass])) {
            $this->apiCache[$apiClass] = new $apiClass(
                $this->httpClient,
                $this->config,
                null,
                $this->hostIndex
            );
        }

        return $this->apiCache[$apiClass];
    }
}
