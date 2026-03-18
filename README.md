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

### Examples

See `examples/`.

## OpenAPI generated client

This repo includes generated API + models under:

- `UniBee\\OpenAPI\\Api\\*`
- `UniBee\\OpenAPI\\Model\\*`

Regenerate with one command:

```bash
./generate.sh
```

See [GENERATING.md](GENERATING.md) for details.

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

