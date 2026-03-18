# Generating / Updating the SDK

This SDK is designed to be compatible with UniBee's API surface and follow the same API class naming as the official Node.js SDK.

If you maintain an OpenAPI spec internally, the recommended long-term approach is:

- generate the `Api/*` and `Model/*` layers from OpenAPI
- keep the lightweight runtime (`Http/*`, `Exception/*`) maintained manually

## Suggested approach (OpenAPI Generator)

1. Export UniBee OpenAPI spec to `openapi.yaml`
2. Generate a PHP client
3. Replace the generated runtime with `src/Http` and `src/Exception` (or adapt generator templates)
4. Keep method names aligned with Node SDK for a consistent developer experience

This repo currently ships a hand-written core subset of the API (subscriptions, invoices, plans, checkout setup) plus a `request()` escape hatch for endpoints not wrapped yet.

