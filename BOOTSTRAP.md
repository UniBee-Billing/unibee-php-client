# Bootstrap

This repository is a Composer library.

## Install dependencies

```bash
composer install
```

## Run tests

```bash
composer test
```

## Run examples

Set your API key:

```bash
export UNIBEE_API_KEY="your_merchant_api_key"
```

Then run:

```bash
php examples/merchant_subscription_list.php
php examples/merchant_plan_list.php
php examples/merchant_invoice_detail.php your_invoice_id
```

