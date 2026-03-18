<?php

declare(strict_types=1);

namespace UniBee\Api;

use UniBee\Http\ApiResponse;

final class SubscriptionApi extends BaseApi
{
    /**
     * List merchant subscriptions.
     *
     * Mirrors Node SDK: merchantSubscriptionListGet()
     *
     * @param array<string, mixed> $query
     */
    public function merchantSubscriptionListGet(array $query = []): ApiResponse
    {
        return $this->request('GET', '/merchant/subscription/list', $query);
    }
}

