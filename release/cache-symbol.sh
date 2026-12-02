#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
command -v curl >/dev/null || { echo 'curl is required.' >&2; exit 1; }
tmp_symbol="$(mktemp public/images/omr-symbol.XXXXXX)"
trap 'rm -f "$tmp_symbol"' EXIT
curl --fail --location --proto '=https' --max-time 30 'https://upload.wikimedia.org/wikipedia/commons/1/1d/Omani_rial_black_medium.svg' -o "$tmp_symbol"
php -r '$s=file_get_contents($argv[1]); if(strlen($s)>20000 || !str_contains($s,"<svg") || preg_match("/<(?:script|foreignObject)|on[a-z]+\\s*=|(?:href|src)\\s*=/i",$s)) exit(1);' "$tmp_symbol"
mv "$tmp_symbol" public/images/omr-symbol.svg
trap - EXIT
echo 'Omani Rial vector cached locally.'
