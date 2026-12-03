#!/usr/bin/env bash
# Default pages, menus, blog posts and demo products for a demo or development site. Idempotent.
# Never run on a live site: it overwrites the content of the seeded pages.
set -euo pipefail
cd "$(dirname "$0")/.."
. ./project.conf
docker compose run --rm -T -e THEME_SLUG="$THEME_SLUG" wpcli wp eval-file - < scripts/seed-pages.php
scripts/seed-demo.sh
