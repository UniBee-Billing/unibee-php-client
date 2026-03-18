<?php

declare(strict_types=1);

namespace UniBee\Model;

final class UnibeeApiMerchantCheckoutNewReq extends JsonModel
{
    public ?string $name = null;
    public ?string $description = null;
}

