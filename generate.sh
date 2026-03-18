#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

DEFAULT_SPEC_URL="https://api.unibee.top/api.sdk.generator.json?hideSecurity=true"

# Keep compatibility with older env var names, but prefer UNIBEE_SPEC_URL (same as Java SDK).
OPENAPI_URL="${UNIBEE_SPEC_URL:-${UNIBEE_OPENAPI_URL:-$DEFAULT_SPEC_URL}}"

OPENAPI_FILE="${UNIBEE_OPENAPI_FILE:-"$ROOT_DIR/.openapi-generator/spec.json"}"
# Generate into a temp dir to avoid overwriting repo root files (composer.json, README, etc.)
OUT_DIR="${UNIBEE_OUT_DIR:-"$ROOT_DIR/.openapi-generator/out"}"
CFG_FILE="${UNIBEE_OPENAPI_CONFIG:-"$ROOT_DIR/config.yaml"}"

if [[ ! -f "$CFG_FILE" ]]; then
  echo "Config file not found: $CFG_FILE"
  exit 2
fi

echo "Downloading OpenAPI spec..."
mkdir -p "$(dirname "$OPENAPI_FILE")"
curl -fsSL "$OPENAPI_URL" -o "$OPENAPI_FILE"

echo "Generating PHP client (OpenAPI Generator)..."

run_generator() {
  local input="$1"
  local config="$2"
  local out="$3"
  local extra_args
  extra_args=(--global-property=apis,models,apiDocs=false,modelDocs=false,apiTests=false,modelTests=false,supportingFiles=)

  if command -v openapi-generator-cli >/dev/null 2>&1; then
    openapi-generator-cli generate -i "$input" -c "$config" -o "$out" "${extra_args[@]}"
    return 0
  fi

  if command -v java >/dev/null 2>&1; then
    local version jar_dir jar_name jar_path jar_url
    version="$(php -r 'echo json_decode(file_get_contents("openapitools.json"), true)["generator-cli"]["version"] ?? "7.8.0";')"
    jar_dir="$ROOT_DIR/.openapi-generator"
    jar_name="openapi-generator-cli-${version}.jar"
    jar_path="${jar_dir}/${jar_name}"
    jar_url="https://repo1.maven.org/maven2/org/openapitools/openapi-generator-cli/${version}/${jar_name}"

    mkdir -p "$jar_dir"
    if [[ ! -f "$jar_path" ]]; then
      echo "Downloading OpenAPI Generator CLI JAR (${version})..."
      curl -fsSL --connect-timeout 30 --max-time 120 -o "$jar_path" "$jar_url" || { rm -f "$jar_path"; exit 2; }
    fi

    java -jar "$jar_path" generate -i "$input" -c "$config" -o "$out" "${extra_args[@]}"
    return 0
  fi

  if command -v docker >/dev/null 2>&1; then
    local version
    version="$(php -r 'echo json_decode(file_get_contents("openapitools.json"), true)["generator-cli"]["version"] ?? "7.8.0";')"
    docker run --rm \
      -v "$ROOT_DIR:/local" \
      "openapitools/openapi-generator-cli:${version}" \
      generate -i "/local/$(basename "$input")" -c "/local/$(basename "$config")" -o "/local/$(basename "$out")" "${extra_args[@]}"
    return 0
  fi

  echo "No generator runtime available."
  echo "Install one of: openapi-generator-cli, Java, or Docker. Then re-run ./generate.sh"
  exit 2
}

echo "Cleaning previously generated code..."
rm -rf "$ROOT_DIR/src/OpenAPI/Api" "$ROOT_DIR/src/OpenAPI/Model"

echo "Generating into temp dir..."
rm -rf "$OUT_DIR"
mkdir -p "$OUT_DIR"
run_generator "$OPENAPI_FILE" "$CFG_FILE" "$OUT_DIR"

echo "Syncing generated code into src/OpenAPI..."
if [[ ! -d "$OUT_DIR/src/OpenAPI/Api" || ! -d "$OUT_DIR/src/OpenAPI/Model" ]]; then
  echo "Generation did not produce expected directories:"
  echo "  $OUT_DIR/src/OpenAPI/Api"
  echo "  $OUT_DIR/src/OpenAPI/Model"
  exit 2
fi

mkdir -p "$ROOT_DIR/src/OpenAPI"
cp -R "$OUT_DIR/src/OpenAPI/Api" "$ROOT_DIR/src/OpenAPI/Api"
cp -R "$OUT_DIR/src/OpenAPI/Model" "$ROOT_DIR/src/OpenAPI/Model"

# Optional supporting files (invoker runtime) may be generated at src/OpenAPI root
for f in ApiException.php Configuration.php HeaderSelector.php ObjectSerializer.php; do
  if [[ -f "$OUT_DIR/src/OpenAPI/$f" ]]; then
    cp "$OUT_DIR/src/OpenAPI/$f" "$ROOT_DIR/src/OpenAPI/$f"
  fi
done

echo "Regenerating Composer autoload..."
COMPOSER_ALLOW_SUPERUSER=1 composer dump-autoload

echo "Done."

