<?php

declare(strict_types=1);

namespace UniBee\Model;

final class UnibeeApiMerchantCheckoutGetLinkReq extends JsonModel
{
    public ?int $checkoutId = null;
    public ?int $planId = null;
}

