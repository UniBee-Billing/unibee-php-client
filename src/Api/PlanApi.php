<?php

declare(strict_types=1);

namespace UniBee\Api;

use UniBee\Http\ApiResponse;

final class PlanApi extends BaseApi
{
    /**
     * List plans.
     *
     * Mirrors Node SDK: merchantPlanListGet()
     *
     * @param array<string, mixed> $query
     */
    public function merchantPlanListGet(array $query = []): ApiResponse
    {
        return $this->request('GET', '/merchant/plan/list', $query);
    }
}

