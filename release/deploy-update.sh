#!/usr/bin/env bash
set -euo pipefail
release_root="$(cd "$(dirname "$0")/.." && pwd)"
if [ "$#" -ne 1 ]; then
    echo 'Usage: bash release/deploy-update.sh /absolute/path/to/existing/laravel-project' >&2
    exit 1
fi
live_root="$(cd "$1" && pwd)"
[ "$live_root" != "$release_root" ] || { echo 'Choose the existing live/staging project, not this extracted release.' >&2; exit 1; }
[ -f "$live_root/vendor/autoload.php" ] && [ -f "$live_root/bootstrap/app.php" ] || { echo 'Existing Laravel installation with vendor is required.' >&2; exit 1; }
command -v php >/dev/null || { echo 'PHP CLI is required.' >&2; exit 1; }
php -r 'if (PHP_VERSION_ID < 80300) { fwrite(STDERR,"PHP 8.3+ required by project source.\n"); exit(1); }'
# Check the actual target dependency requirements before any file changes.
php -r 'require $argv[1];' "$live_root/vendor/autoload.php"
while IFS= read -r file; do
    [ -f "$release_root/$file" ] || { echo "Missing release file: $file" >&2; exit 1; }
    case "$file" in *.php|artisan) php -l "$release_root/$file" >/dev/null;; esac
done < "$release_root/release/changed-files.txt"
backup_root="$live_root/storage/app/deployment-backups/lamset-v2-$(date +%Y%m%d-%H%M%S)"
mkdir -p "$backup_root/files"
: > "$backup_root/new-files.txt"
while IFS= read -r file; do
    if [ -f "$live_root/$file" ]; then
        mkdir -p "$backup_root/files/$(dirname "$file")"
        cp -p "$live_root/$file" "$backup_root/files/$file"
    else
        printf '%s\n' "$file" >> "$backup_root/new-files.txt"
    fi
done < "$release_root/release/changed-files.txt"
# The migration adds a nullable column only. Take a DB backup in your hosting panel before deployment.
if [ -f "$live_root/artisan" ]; then (cd "$live_root" && php artisan down); fi
restore_on_failure() {
    status=$?
    if [ "$status" -ne 0 ]; then
        cp -a "$backup_root/files/." "$live_root/"
        while IFS= read -r file; do rm -f "$live_root/$file"; done < "$backup_root/new-files.txt"
        if [ -f "$live_root/artisan" ]; then
            (cd "$live_root" && php artisan optimize:clear && php artisan up) || true
        else
            php "$release_root/release/recover.php" "$live_root" || true
        fi
        echo "Update failed; changed code restored. Backup: $backup_root. The additive published_at column may remain." >&2
    fi
    exit "$status"
}
trap restore_on_failure EXIT
while IFS= read -r file; do
    mkdir -p "$live_root/$(dirname "$file")"
    cp "$release_root/$file" "$live_root/$file"
done < "$release_root/release/changed-files.txt"
cd "$live_root"
php artisan optimize:clear
php artisan migrate --path=database/migrations/2026_09_30_000001_add_publication_date_to_products.php --force
# A physical public/storage folder is supported; do not overwrite it with a symlink.
if [ ! -e public/storage ]; then php artisan storage:link; fi
if [ -d public/storage ] && [ ! -L public/storage ]; then
    mkdir -p storage/app/public/store-sections
    if [ ! -e public/storage/store-sections ]; then
        ln -s "../../storage/app/public/store-sections" public/storage/store-sections
    fi
fi
php artisan view:cache
php artisan route:list --path=admin/sections
php artisan up
trap - EXIT
printf '%s\n' "Update installed. Backup: $backup_root" 'Open /admin/settings and /admin/sections to verify with an admin account.'
