<?php

declare(strict_types=1);

namespace UniBee\Tests;

use PHPUnit\Framework\TestCase;
use UniBee\Api\CheckoutSetupApi;
use UniBee\Api\InvoiceApi;
use UniBee\Api\PlanApi;
use UniBee\Api\SubscriptionApi;
use UniBee\Model\UnibeeApiMerchantCheckoutGetLinkReq;
use UniBee\Model\UnibeeApiMerchantCheckoutNewReq;

final class SmokeTest extends TestCase
{
    public function testClassesAutoload(): void
    {
        self::assertTrue(class_exists(SubscriptionApi::class));
        self::assertTrue(class_exists(InvoiceApi::class));
        self::assertTrue(class_exists(PlanApi::class));
        self::assertTrue(class_exists(CheckoutSetupApi::class));
        self::assertTrue(class_exists(UnibeeApiMerchantCheckoutNewReq::class));
        self::assertTrue(class_exists(UnibeeApiMerchantCheckoutGetLinkReq::class));
    }
}

