# UniBee PHP SDK

The official PHP library for the UniBee Billing API. It provides a simple way to integrate subscriptions, invoices, payments, users, plans, and more into your PHP application.

This repository is intentionally aligned with the structure and ergonomics of the official Node.js SDK: [UniBee Node.js SDK](https://github.com/UniBee-Billing/unibee-nodejs-client).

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

List subscriptions:

```php
<?php

use UniBee\Api\SubscriptionApi;

$api = new SubscriptionApi('https://api.unibee.top');
$api->setDefaultHeaders(['Authorization' => 'your_merchant_api_key']);

$res = $api->merchantSubscriptionListGet();
var_dump($res->body);
```

Get a single invoice:

```php
<?php

use UniBee\Api\InvoiceApi;

$api = new InvoiceApi('https://api.unibee.top');
$api->setDefaultHeaders(['Authorization' => 'your_merchant_api_key']);

$invoiceId = 'your_invoice_id';
$res = $api->merchantInvoiceDetailGet($invoiceId);
var_dump($res->body);
```

List plans:

```php
<?php

use UniBee\Api\PlanApi;

$api = new PlanApi('https://api.unibee.top');
$api->setDefaultHeaders(['Authorization' => 'your_merchant_api_key']);

$res = $api->merchantPlanListGet();
var_dump($res->body);
```

Create a checkout session:

```php
<?php

use UniBee\Api\CheckoutSetupApi;
use UniBee\Model\UnibeeApiMerchantCheckoutNewReq;

$api = new CheckoutSetupApi('https://api.unibee.top');
$api->setDefaultHeaders(['Authorization' => 'your_merchant_api_key']);

$req = new UnibeeApiMerchantCheckoutNewReq([
  'name' => 'My Checkout',
  'description' => 'Optional description',
]);

$res = $api->merchantCheckoutNewCheckoutPost($req);
var_dump($res->body);
```

Get a checkout link (for a plan):

```php
<?php

use UniBee\Api\CheckoutSetupApi;
use UniBee\Model\UnibeeApiMerchantCheckoutGetLinkReq;

$api = new CheckoutSetupApi('https://api.unibee.top');
$api->setDefaultHeaders(['Authorization' => 'your_merchant_api_key']);

$req = new UnibeeApiMerchantCheckoutGetLinkReq([
  'checkoutId' => 123,
  'planId' => 456,
]);

$res = $api->merchantCheckoutGetLinkPost($req);
var_dump($res->body);
```

### Per-request configuration

You can override base path or headers for a dedicated client instance:

```php
$api = new SubscriptionApi('https://api.unibee.top', [
  'Authorization' => 'another_key',
]);
```

### Error handling

```php
<?php

use UniBee\Api\InvoiceApi;
use UniBee\Exception\HttpError;

$api = new InvoiceApi('https://api.unibee.top');
$api->setDefaultHeaders(['Authorization' => 'your_merchant_api_key']);

try {
  $res = $api->merchantInvoiceDetailGet('your_invoice_id');
} catch (HttpError $err) {
  echo "HTTP status: {$err->statusCode}\n";
  echo "Response:\n";
  var_dump($err->body);
  throw $err;
}
```

## Configuration

| Option | Description | Default |
| --- | --- | --- |
| `basePath` | API base URL (constructor) | `https://api.unibee.top` |
| `defaultHeaders` | Auth header, e.g. `['Authorization' => 'your_key']` | — |
| `timeout` | Request timeout seconds | `30` |

## Development

Bootstrap:

```bash
./bootstrap.sh
```

Run tests:

```bash
composer test
```

## Generating the client

This repo supports OpenAPI Generator-based regeneration (similar to the UniBee Java SDK).

```bash
./generate.sh
```

See [GENERATING.md](GENERATING.md) for details.

### Generated API namespace

After running `./generate.sh`, the generated classes are available under:

- `UniBee\\OpenAPI\\Api\\*`
- `UniBee\\OpenAPI\\Model\\*`

## License

MIT. See [LICENSE](LICENSE).

