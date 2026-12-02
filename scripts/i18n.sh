#!/usr/bin/env bash
# Regenerates the .pot templates and compiles the .po files into .mo.
# Source strings are English; translations live in the .po files, which are edited by hand.
# Usage: scripts/i18n.sh
set -euo pipefail
cd "$(dirname "$0")/.."
. ./project.conf

wp() {
	docker compose run --rm -T --user "$(id -u):$(id -g)" wpcli wp "$@"
}

P="wp-content/plugins/${PLUGIN_SLUG}"
T="wp-content/themes/${THEME_SLUG}"
wp i18n make-pot "$P" "$P/languages/${PLUGIN_SLUG}.pot" --domain="${PLUGIN_SLUG}"
wp i18n make-pot "$T" "$T/languages/${THEME_SLUG}.pot" --domain="${THEME_SLUG}"
wp i18n make-mo "$P/languages"
wp i18n make-mo "$T/languages"
