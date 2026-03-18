<?php

declare(strict_types=1);

namespace UniBee\Exception;

use RuntimeException;

final class HttpError extends RuntimeException
{
    public function __construct(
        public readonly int $statusCode,
        public readonly mixed $body,
        public readonly array $headers,
        string $message = ''
    ) {
        parent::__construct($message !== '' ? $message : "HTTP error {$statusCode}");
    }
}

