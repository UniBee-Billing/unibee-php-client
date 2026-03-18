<?php

declare(strict_types=1);

namespace UniBee\Api;

use UniBee\Http\ApiClient;
use UniBee\Http\ApiResponse;

abstract class BaseApi
{
    protected ApiClient $client;

    public function __construct(
        string $basePath = 'https://api.unibee.top',
        array $defaultHeaders = [],
        ?ApiClient $client = null
    ) {
        $this->client = $client ?? new ApiClient($basePath, $defaultHeaders);
    }

    public function setDefaultHeaders(array $headers): void
    {
        $this->client->setDefaultHeaders($headers);
    }

    public function getDefaultHeaders(): array
    {
        return $this->client->getDefaultHeaders();
    }

    public function setBasePath(string $basePath): void
    {
        $this->client->setBasePath($basePath);
    }

    public function getBasePath(): string
    {
        return $this->client->getBasePath();
    }

    public function setTimeout(float $timeoutSeconds): void
    {
        $this->client->setTimeout($timeoutSeconds);
    }

    public function getTimeout(): float
    {
        return $this->client->getTimeout();
    }

    /**
     * Low-level escape hatch for endpoints not wrapped yet.
     *
     * @param array<string, mixed> $query
     * @param array<string, mixed>|null $json
     * @param array<string, string> $headers
     */
    public function request(string $method, string $path, array $query = [], ?array $json = null, array $headers = []): ApiResponse
    {
        return $this->client->request($method, $path, $query, $json, $headers);
    }
}

