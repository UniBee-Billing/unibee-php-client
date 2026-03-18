<?php

declare(strict_types=1);

namespace UniBee\Api;

use UniBee\Http\ApiResponse;

final class InvoiceApi extends BaseApi
{
    /**
     * Get invoice detail.
     *
     * Mirrors Node SDK: merchantInvoiceDetailGet(invoiceId)
     */
    public function merchantInvoiceDetailGet(string $invoiceId): ApiResponse
    {
        $encoded = rawurlencode($invoiceId);
        return $this->request('GET', "/merchant/invoice/detail/{$encoded}");
    }
}

