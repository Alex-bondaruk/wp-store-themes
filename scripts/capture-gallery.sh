#!/usr/bin/env bash
# Re-captures the gallery screenshots for every theme on the local stack and converts them to WebP.
# Needs the running local site with the demo catalog (scripts/seed-demo.sh). Restores the previously active theme.
# Usage: scripts/capture-gallery.sh [theme ...]   (default: all themes)
set -euo pipefail
cd "$(dirname "$0")/.."

themes=("$@")
[ ${#themes[@]} -gt 0 ] || themes=(pure volt folio mart norm frame)
wp() { docker compose run --rm -T wpcli wp "$@"; }
previous="$(wp theme list --status=active --field=name | tail -1 | tr -d '\r')"

for t in "${themes[@]}"; do
	echo "== $t"
	wp theme activate "$t" >/dev/null
	THEME_SLUG="$t" scripts/seed-pages.sh >/dev/null
	wp cache flush >/dev/null 2>&1 || true
	node scripts/capture-gallery.js "$t" "${E2E_BASE_URL:-http://localhost:8103}"
	python3 - "$t" <<'PY'
import sys, glob, os
from PIL import Image
for f in glob.glob(f'gallery/img/{sys.argv[1]}/*.png'):
    Image.open(f).convert('RGB').save(f[:-4] + '.webp', 'WEBP', quality=80, method=6)
    os.remove(f)
PY
done
python3 scripts/build-gallery-manifest.py
wp theme activate "$previous" >/dev/null
echo "Done. Screenshots are in gallery/img/."
