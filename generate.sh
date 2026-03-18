#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

OPENAPI_URL="${UNIBEE_OPENAPI_URL:-}"
OPENAPI_FILE="${UNIBEE_OPENAPI_FILE:-"$ROOT_DIR/openapi.json"}"
GEN_DIR="${UNIBEE_GEN_DIR:-"$ROOT_DIR/generated"}"
CFG_FILE="${UNIBEE_OPENAPI_CONFIG:-"$ROOT_DIR/config.yaml"}"

if [[ -z "$OPENAPI_URL" ]]; then
  echo "UNIBEE_OPENAPI_URL is required."
  echo "Example:"
  echo "  export UNIBEE_OPENAPI_URL=\"https://<your-host>/openapi.json\""
  exit 2
fi

if [[ ! -f "$CFG_FILE" ]]; then
  echo "Config file not found: $CFG_FILE"
  exit 2
fi

echo "Downloading OpenAPI spec..."
curl -fsSL "$OPENAPI_URL" -o "$OPENAPI_FILE"

echo "Generating PHP client (OpenAPI Generator)..."

run_generator() {
  local input="$1"
  local config="$2"
  local out="$3"

  if command -v openapi-generator-cli >/dev/null 2>&1; then
    openapi-generator-cli generate -i "$input" -c "$config" -o "$out"
    return 0
  fi

  if command -v docker >/dev/null 2>&1; then
    local version
    version="$(php -r 'echo json_decode(file_get_contents("openapitools.json"), true)["generator-cli"]["version"] ?? "7.8.0";')"
    docker run --rm \
      -v "$ROOT_DIR:/local" \
      "openapitools/openapi-generator-cli:${version}" \
      generate -i "/local/$(basename "$input")" -c "/local/$(basename "$config")" -o "/local/$(basename "$out")"
    return 0
  fi

  echo "Neither 'openapi-generator-cli' nor 'docker' is available."
  echo "Install one of them, then re-run ./generate.sh"
  exit 2
}

rm -rf "$GEN_DIR"
mkdir -p "$GEN_DIR"

run_generator "$OPENAPI_FILE" "$CFG_FILE" "$GEN_DIR"

echo "Syncing generated Api/Model into src/OpenAPI..."
rm -rf "$ROOT_DIR/src/OpenAPI/Api" "$ROOT_DIR/src/OpenAPI/Model"
mkdir -p "$ROOT_DIR/src/OpenAPI"

if [[ ! -d "$GEN_DIR/lib/Api" || ! -d "$GEN_DIR/lib/Model" ]]; then
  echo "Generation did not produce expected directories:"
  echo "  $GEN_DIR/lib/Api"
  echo "  $GEN_DIR/lib/Model"
  exit 2
fi

cp -R "$GEN_DIR/lib/Api" "$ROOT_DIR/src/OpenAPI/Api"
cp -R "$GEN_DIR/lib/Model" "$ROOT_DIR/src/OpenAPI/Model"

echo "Regenerating Composer autoload..."
COMPOSER_ALLOW_SUPERUSER=1 composer dump-autoload

echo "Done."

