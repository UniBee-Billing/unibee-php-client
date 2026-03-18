<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use UniBee\Api\CheckoutSetupApi;
use UniBee\Exception\HttpError;
use UniBee\Model\UnibeeApiMerchantCheckoutGetLinkReq;
use UniBee\Model\UnibeeApiMerchantCheckoutNewReq;

$api = new CheckoutSetupApi('https://api.unibee.top');
$api->setDefaultHeaders(['Authorization' => getenv('UNIBEE_API_KEY') ?: 'your_merchant_api_key']);

$createReq = new UnibeeApiMerchantCheckoutNewReq([
    'name' => 'My Checkout',
    'description' => 'Optional description',
]);

try {
    $createRes = $api->merchantCheckoutNewCheckoutPost($createReq);
    var_dump($createRes->body);
} catch (HttpError $e) {
    fwrite(STDERR, "HTTP status: {$e->statusCode}\n");
    fwrite(STDERR, "Response:\n");
    var_dump($e->body);
    exit(1);
}

// If API returns created checkout id, put it here for the next step.
$checkoutId = $createRes->body['data']['checkoutId'] ?? null;
$planId = $createRes->body['data']['planId'] ?? null;

if ($checkoutId === null || $planId === null) {
    fwrite(STDERR, "Could not infer checkoutId/planId from response; pass them manually.\n");
    exit(1);
}

$linkReq = new UnibeeApiMerchantCheckoutGetLinkReq([
    'checkoutId' => (int) $checkoutId,
    'planId' => (int) $planId,
]);

try {
    $linkRes = $api->merchantCheckoutGetLinkPost($linkReq);
    var_dump($linkRes->body);
} catch (HttpError $e) {
    fwrite(STDERR, "HTTP status: {$e->statusCode}\n");
    fwrite(STDERR, "Response:\n");
    var_dump($e->body);
    exit(1);
}

