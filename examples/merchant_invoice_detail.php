<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use UniBee\Api\InvoiceApi;
use UniBee\Exception\HttpError;

$api = new InvoiceApi('https://api.unibee.top');
$api->setDefaultHeaders(['Authorization' => getenv('UNIBEE_API_KEY') ?: 'your_merchant_api_key']);

$invoiceId = $argv[1] ?? 'your_invoice_id';

try {
    $res = $api->merchantInvoiceDetailGet($invoiceId);
    var_dump($res->body);
} catch (HttpError $e) {
    fwrite(STDERR, "HTTP status: {$e->statusCode}\n");
    fwrite(STDERR, "Response:\n");
    var_dump($e->body);
    exit(1);
}

