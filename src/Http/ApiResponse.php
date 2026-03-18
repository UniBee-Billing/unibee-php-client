<?php

declare(strict_types=1);

namespace UniBee\Http;

final class ApiResponse
{
    public function __construct(
        public readonly int $statusCode,
        public readonly array $headers,
        public readonly mixed $body,
        public readonly ?string $rawBody = null
    ) {
    }
}

