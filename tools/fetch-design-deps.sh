#!/usr/bin/env bash
# Fetch locally; do not load third-party requests at runtime.
set -euo pipefail
cd "$(dirname "$0")/.."
command -v curl >/dev/null || { echo 'curl required'; exit 1; }
mkdir -p public/assets/vendor/bootstrap public/assets/fonts
fetch() { local url="$1" dest="$2"; if [[ -s "$dest" ]]; then echo "Keeping existing: $dest"; return; fi; local tmp; tmp=$(mktemp "${dest}.XXXXXX"); if curl --fail --location --silent --show-error --retry 2 "$url" -o "$tmp" && [[ -s "$tmp" ]]; then mv "$tmp" "$dest"; else rm -f "$tmp"; return 1; fi; }
# Version pinned to Bootstrap 5.3.8 (official distribution).
base=https://cdn.jsdelivr.net/npm/bootstrap@5.3.8
fetch "$base/dist/css/bootstrap.min.css" public/assets/vendor/bootstrap/bootstrap.min.css
fetch "$base/dist/js/bootstrap.bundle.min.js" public/assets/vendor/bootstrap/bootstrap.bundle.min.js
fetch "$base/LICENSE" public/assets/vendor/bootstrap/LICENSE
fonts=https://raw.githubusercontent.com/google/fonts/main/ofl
# OFL files fetched with the fonts. No font binaries bundled in the ZIP.
fetch "$fonts/fredoka/OFL.txt" public/assets/fonts/Fredoka-OFL.txt
fetch "$fonts/fredoka/Fredoka%5Bwdth%2Cwght%5D.ttf" public/assets/fonts/Fredoka.ttf
fetch "$fonts/nunito/OFL.txt" public/assets/fonts/Nunito-OFL.txt
fetch "$fonts/nunito/Nunito%5Bwght%5D.ttf" public/assets/fonts/Nunito.ttf
printf 'Local CSS, JS and fonts fetched. Verify sources/licenses and commit approved copies for reproducibility.\n'
