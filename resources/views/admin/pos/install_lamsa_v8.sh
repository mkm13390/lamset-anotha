#!/bin/sh
set -eu
cd /home/u196107464/domains/store.lamstanotha.com/laravel/lamset-anotha
FILE=resources/views/admin/pos/index.blade.php
SOURCE=lamsa_infinity_v8_index.blade.php
PHP=/opt/alt/php84/usr/bin/php
[ -f "$FILE" ] && [ -f "$SOURCE" ] || { echo 'Missing POS view or V8 file in project root'; exit 1; }
BACKUP="${FILE}.backup-v8-$(date +%Y%m%d-%H%M%S)"
cp -p "$FILE" "$BACKUP"
cp "$SOURCE" "$FILE"
if ! "$PHP" artisan view:clear || ! "$PHP" artisan view:cache; then
 cp "$BACKUP" "$FILE"
 "$PHP" artisan view:clear || true
 "$PHP" artisan view:cache || true
 echo 'Installation failed. Original view restored.'
 exit 1
fi
echo 'LAMSA INFINITY V8 installed successfully'
echo "BACKUP: $BACKUP"
