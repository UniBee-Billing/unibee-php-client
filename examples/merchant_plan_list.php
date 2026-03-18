<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use UniBee\Api\PlanApi;
use UniBee\Exception\HttpError;

$api = new PlanApi('https://api.unibee.top');
$api->setDefaultHeaders(['Authorization' => getenv('UNIBEE_API_KEY') ?: 'your_merchant_api_key']);

try {
    $res = $api->merchantPlanListGet();
    var_dump($res->body);
} catch (HttpError $e) {
    fwrite(STDERR, "HTTP status: {$e->statusCode}\n");
    fwrite(STDERR, "Response:\n");
    var_dump($e->body);
    exit(1);
}

