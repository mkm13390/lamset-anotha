#!/bin/sh
set -eu
cd /home/u196107464/domains/store.lamstanotha.com/laravel/lamset-anotha
FILE=resources/views/admin/pos/index.blade.php
SOURCE=lamsa_infinity_v6_index.blade.php
[ -f "$FILE" ] || { echo 'POS file missing'; exit 1; }
[ -f "$SOURCE" ] || { echo 'Upload lamsa_infinity_v6_index.blade.php to the Laravel project root first'; exit 1; }
BACKUP="${FILE}.backup-$(date +%Y%m%d-%H%M%S)"
cp -p "$FILE" "$BACKUP"
cp "$SOURCE" "$FILE"
PHP=/opt/alt/php84/usr/bin/php
if ! "$PHP" artisan view:clear || ! "$PHP" artisan view:cache; then
  echo 'Blade compile failed; restoring backup'
  cp "$BACKUP" "$FILE"
  "$PHP" artisan view:clear
  "$PHP" artisan view:cache || true
  exit 1
fi
echo 'LAMSA INFINITY V6 installed successfully'
echo "Backup: $BACKUP"
