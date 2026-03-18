<?php

declare(strict_types=1);

namespace UniBee\Http;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\ResponseInterface;
use UniBee\Exception\HttpError;

final class ApiClient
{
    private Client $http;
    private string $basePath;
    private array $defaultHeaders;
    private float $timeout;

    public function __construct(
        string $basePath = 'https://api.unibee.top',
        array $defaultHeaders = [],
        float $timeout = 30.0,
        ?Client $httpClient = null
    ) {
        $this->basePath = rtrim($basePath, '/');
        $this->defaultHeaders = $defaultHeaders;
        $this->timeout = $timeout;
        $this->http = $httpClient ?? new Client();
    }

    public function setBasePath(string $basePath): void
    {
        $this->basePath = rtrim($basePath, '/');
    }

    public function getBasePath(): string
    {
        return $this->basePath;
    }

    public function setDefaultHeaders(array $headers): void
    {
        $this->defaultHeaders = $headers;
    }

    public function getDefaultHeaders(): array
    {
        return $this->defaultHeaders;
    }

    public function setTimeout(float $timeoutSeconds): void
    {
        $this->timeout = $timeoutSeconds;
    }

    public function getTimeout(): float
    {
        return $this->timeout;
    }

    /**
     * @param array<string, mixed> $query
     * @param array<string, mixed>|null $json
     * @param array<string, string> $headers
     */
    public function request(
        string $method,
        string $path,
        array $query = [],
        ?array $json = null,
        array $headers = []
    ): ApiResponse {
        $url = $this->basePath . '/' . ltrim($path, '/');

        $mergedHeaders = $this->defaultHeaders;
        foreach ($headers as $k => $v) {
            $mergedHeaders[$k] = $v;
        }

        $opts = [
            'headers' => $mergedHeaders,
            'query' => $query,
            'timeout' => $this->timeout,
            'http_errors' => false,
        ];
        if ($json !== null) {
            $opts['json'] = $json;
        }

        try {
            $resp = $this->http->request($method, $url, $opts);
        } catch (GuzzleException $e) {
            throw new HttpError(0, null, [], $e->getMessage());
        }

        return $this->toApiResponse($resp);
    }

    private function toApiResponse(ResponseInterface $resp): ApiResponse
    {
        $status = $resp->getStatusCode();
        $headers = $resp->getHeaders();
        $raw = (string) $resp->getBody();

        $contentType = $resp->getHeaderLine('Content-Type');
        $isJson = stripos($contentType, 'application/json') !== false || stripos($contentType, '+json') !== false;
        $decoded = $raw;
        if ($isJson && $raw !== '') {
            $decoded = json_decode($raw, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $decoded = $raw;
            }
        }

        if ($status >= 400) {
            throw new HttpError($status, $decoded, $headers);
        }

        return new ApiResponse($status, $headers, $decoded, $raw);
    }
}

