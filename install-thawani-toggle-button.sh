#!/usr/bin/env bash
set -euo pipefail

PHP_BIN="/opt/alt/php84/usr/bin/php"
PATCH_DIR="thawani-toggle-update"
STAMP="$(date +%Y%m%d-%H%M%S)"
BACKUP_DIR="storage/app/deployment-backups/thawani-toggle-${STAMP}"

FILES=(
  "app/Services/ThawaniPaymentService.php"
  "app/Http/Controllers/Admin/PaymentAdminController.php"
  "app/Http/Controllers/CheckoutController.php"
  "resources/views/admin/payments/index.blade.php"
  "resources/views/layouts/store.blade.php"
  "routes/web.php"
)

if [[ ! -f artisan ]]; then
  echo "ERROR: Run this script from the Laravel project directory."
  exit 1
fi

if [[ ! -x "$PHP_BIN" ]]; then
  PHP_BIN="php"
fi

for file in "${FILES[@]}"; do
  if [[ ! -f "$PATCH_DIR/$file" ]]; then
    echo "ERROR: Missing update file: $PATCH_DIR/$file"
    exit 1
  fi

  if [[ ! -f "$file" ]]; then
    echo "ERROR: Missing project file: $file"
    exit 1
  fi
done

"$PHP_BIN" -l "$PATCH_DIR/app/Services/ThawaniPaymentService.php" >/dev/null
"$PHP_BIN" -l "$PATCH_DIR/app/Http/Controllers/Admin/PaymentAdminController.php" >/dev/null
"$PHP_BIN" -l "$PATCH_DIR/app/Http/Controllers/CheckoutController.php" >/dev/null
"$PHP_BIN" -l "$PATCH_DIR/routes/web.php" >/dev/null

for file in "${FILES[@]}"; do
  mkdir -p "$BACKUP_DIR/$(dirname "$file")"
  cp "$file" "$BACKUP_DIR/$file"
  cp "$PATCH_DIR/$file" "$file"
done

"$PHP_BIN" artisan optimize:clear
"$PHP_BIN" artisan route:list --name=admin.payments.thawani.toggle >/dev/null

grep -q "إغلاق بوابة ثواني" resources/views/admin/payments/index.blade.php
grep -q "public function toggleThawani" app/Http/Controllers/Admin/PaymentAdminController.php

echo "DONE: Thawani open/close button installed successfully."
echo "Backup created at: $BACKUP_DIR"
