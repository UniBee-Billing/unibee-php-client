#!/usr/bin/env bash
set -euo pipefail

if ! command -v php >/dev/null 2>&1; then
  echo "PHP is required. On Ubuntu:"
  echo "  sudo apt-get update && sudo apt-get install -y php-cli"
  exit 2
fi

if ! command -v composer >/dev/null 2>&1; then
  echo "Composer is required. On Ubuntu:"
  echo "  sudo apt-get update && sudo apt-get install -y composer"
  exit 2
fi

COMPOSER_ALLOW_SUPERUSER=1 composer install

echo "Bootstrap complete."

