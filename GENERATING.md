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

2. Generate:

```bash
./generate.sh
```

After generation, `composer dump-autoload` is executed automatically.

### Custom spec URL (optional)

By default, `generate.sh` uses the same spec URL as the UniBee Java SDK:

- `https://api.unibee.top/api.sdk.generator.json?hideSecurity=true`

To override:

```bash
UNIBEE_SPEC_URL="https://your-api.example.com/api.sdk.generator.json?hideSecurity=true" ./generate.sh
```

## Configuration files

- `config.yaml`: OpenAPI Generator config for PHP (guzzle library)
- `openapitools.json`: generator version pin
- `.openapi-generator-ignore`: ignores non-essential generated artifacts

## Notes

- If you have `openapi-generator-cli` installed locally, `generate.sh` uses it.
- Otherwise it falls back to Java (downloads the OpenAPI Generator CLI JAR automatically).
- If Java is not available but Docker is, `generate.sh` runs `openapitools/openapi-generator-cli:<version>` automatically.


