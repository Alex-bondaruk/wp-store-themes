#!/usr/bin/env bash
# Demo products for local development and CI. Never for the live site!
# Usage: scripts/seed-demo.sh [--clean]
set -euo pipefail
cd "$(dirname "$0")/.."
. ./project.conf
[ "${1:-}" = "--clean" ] && export DEMO_CLEAN=1
docker compose run --rm -T -e DEMO_CLEAN="${DEMO_CLEAN:-}" -e CODE_PREFIX="$CODE_PREFIX" wpcli wp eval-file - < scripts/seed-demo.php
