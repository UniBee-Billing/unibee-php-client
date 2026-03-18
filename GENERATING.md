# Generating / Updating the SDK

This repository supports **OpenAPI Generator**-based regeneration similar to the official UniBee Java SDK repo: [unibee-java-client](https://github.com/UniBee-Billing/unibee-java-client).

## What gets generated

- Generated API + models are synced into:
  - `src/OpenAPI/Api`
  - `src/OpenAPI/Model`

The lightweight runtime in `src/Http` and `src/Exception` is maintained manually.

## One-command generation

1. Bootstrap dependencies:

```bash
./bootstrap.sh
```

2. Provide your OpenAPI spec URL and generate:

```bash
export UNIBEE_OPENAPI_URL="https://<your-host>/openapi.json"
./generate.sh
```

After generation, `composer dump-autoload` is executed automatically.

## Configuration files

- `config.yaml`: OpenAPI Generator config for PHP (guzzle library)
- `openapitools.json`: generator version pin
- `.openapi-generator-ignore`: ignores non-essential generated artifacts

## Notes

- If you have `openapi-generator-cli` installed locally, `generate.sh` uses it.
- Otherwise, if Docker is available, `generate.sh` runs `openapitools/openapi-generator-cli:<version>` automatically.


