<?php

declare(strict_types=1);

namespace UniBee\Api;

use UniBee\Http\ApiResponse;
use UniBee\Model\UnibeeApiMerchantCheckoutGetLinkReq;
use UniBee\Model\UnibeeApiMerchantCheckoutNewReq;

final class CheckoutSetupApi extends BaseApi
{
    /**
     * Create a checkout.
     *
     * Mirrors Node SDK: merchantCheckoutNewCheckoutPost(req)
     */
    public function merchantCheckoutNewCheckoutPost(UnibeeApiMerchantCheckoutNewReq $req): ApiResponse
    {
        return $this->request('POST', '/merchant/checkout/new/checkout', [], $req->toArray());
    }

    /**
     * Get checkout link.
     *
     * Mirrors Node SDK: merchantCheckoutGetLinkPost(req)
     */
    public function merchantCheckoutGetLinkPost(UnibeeApiMerchantCheckoutGetLinkReq $req): ApiResponse
    {
        return $this->request('POST', '/merchant/checkout/get/link', [], $req->toArray());
    }
}

