# UniBee PHP SDK

The official PHP library for the UniBee Billing API. It provides a simple way to integrate subscriptions, invoices, payments, users, plans, and more into your PHP application.

This repository is aligned with the ergonomics of the official Node.js SDK: [UniBee Node.js SDK](https://github.com/UniBee-Billing/unibee-nodejs-client).

## Installation

Install via Composer:

```bash
composer require unibee/unibee
```

### Requirements

- **PHP 8.1+**

## Usage

Configure the client with your merchant credentials (from the UniBee Dashboard):

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use UniBee\Api\SubscriptionApi;
use UniBee\Api\InvoiceApi;
use UniBee\Api\PlanApi;
use UniBee\Api\CheckoutSetupApi;

$basePath = 'https://api.unibee.top';
$apiKey = 'your_merchant_api_key';

$subscriptionApi = new SubscriptionApi($basePath);
$subscriptionApi->setDefaultHeaders(['Authorization' => $apiKey]);

$invoiceApi = new InvoiceApi($basePath);
$invoiceApi->setDefaultHeaders(['Authorization' => $apiKey]);

$planApi = new PlanApi($basePath);
$planApi->setDefaultHeaders(['Authorization' => $apiKey]);

$checkoutApi = new CheckoutSetupApi($basePath);
$checkoutApi->setDefaultHeaders(['Authorization' => $apiKey]);
```

## UniBee client configuration (PHP)

### Authentication

Use your **Merchant API Key** from the UniBee Dashboard and pass it as the `Authorization` header:

```php
$api->setDefaultHeaders(['Authorization' => $apiKey]);
```

### Base URL / Environments

Set the API base URL in the constructor:

```php
$api = new SubscriptionApi('https://api.unibee.top');
```

### Timeout

You can set a request timeout (seconds):

```php
$api->setTimeout(30);
```

### Error handling

All non-2xx responses throw `UniBee\Exception\HttpError`:

```php
<?php

use UniBee\Api\InvoiceApi;
use UniBee\Exception\HttpError;

$api = new InvoiceApi('https://api.unibee.top');
$api->setDefaultHeaders(['Authorization' => $apiKey]);

try {
    $res = $api->merchantInvoiceDetailGet('your_invoice_id');
    var_dump($res->body);
} catch (HttpError $e) {
    echo "HTTP status: {$e->statusCode}\n";
    var_dump($e->body);
}
```

### Examples

See `examples/`.

## Development

Bootstrap:

```bash
./bootstrap.sh
```

Run tests:

```bash
composer test
```

## License

MIT. See [LICENSE](LICENSE).

