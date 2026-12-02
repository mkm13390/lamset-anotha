#!/usr/bin/env bash
set -euo pipefail

PHP_BIN="/opt/alt/php84/usr/bin/php"

if [[ ! -f artisan ]]; then
  echo "ERROR: Run this script from the Laravel project directory."
  exit 1
fi

if [[ ! -x "$PHP_BIN" ]]; then
  PHP_BIN="php"
fi

"$PHP_BIN" artisan migrate --force
"$PHP_BIN" artisan optimize:clear
"$PHP_BIN" artisan storage:link >/dev/null 2>&1 || true

PUBLIC_HTML="../../public_html"
if [[ -d "$PUBLIC_HTML" && -f "public/images/thawani-pay.svg" ]]; then
  mkdir -p "$PUBLIC_HTML/images"
  cp "public/images/thawani-pay.svg" "$PUBLIC_HTML/images/thawani-pay.svg"
fi

"$PHP_BIN" artisan store:audit

echo "DONE: Lamset Anotha fixes installed successfully."
