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

PUBLIC_HTML="../../public_html"
mkdir -p "$PUBLIC_HTML/images"
cp "public/images/thawani-pay-official.png" "$PUBLIC_HTML/images/thawani-pay-official.png"

"$PHP_BIN" artisan optimize:clear

grep -q "LAMSET_FLOATING_CONTROLS_FIX_2026_09_09" resources/views/layouts/store.blade.php
test -s "$PUBLIC_HTML/images/thawani-pay-official.png"

echo "DONE: Thawani logo and floating buttons fixed successfully."
