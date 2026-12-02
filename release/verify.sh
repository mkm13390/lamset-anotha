#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
command -v php >/dev/null || { echo 'PHP CLI is required.' >&2; exit 1; }
php -r 'if (PHP_VERSION_ID < 80401) { fwrite(STDERR,"The bundled dependencies require PHP 8.4.1 or newer.\n"); exit(1); }'
while IFS= read -r file; do
    case "$file" in *.php|artisan) php -l "$file" >/dev/null;; esac
done < release/changed-files.txt
php artisan --version
php artisan route:list --path=admin/sections
php artisan view:cache
printf '%s\n' 'PHP syntax, Laravel boot, section routes and Blade compilation passed.'
