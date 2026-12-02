#!/usr/bin/env bash
# One-time WordPress + WooCommerce installation into a running Docker stack.
# Usage: scripts/install.sh   (after `docker compose up -d`)
set -euo pipefail
cd "$(dirname "$0")/.."
set -a; . ./.env; set +a
. ./project.conf
. scripts/plugins.sh
. scripts/lib.sh

wp() { docker compose run --rm -T wpcli wp "$@"; }

if wp core is-installed 2>/dev/null; then
	echo "WordPress is already installed - skipping."
	exit 0
fi

ADMIN_PASS="$(openssl rand -base64 18)"

wp core install --url="$WP_URL" --title="$PROJECT_NAME" \
	--admin_user=admin --admin_password="$ADMIN_PASS" \
	--admin_email=admin@example.com --skip-email
if [ "$DEFAULT_LOCALE" != "en_US" ]; then
	wp language core install "$DEFAULT_LOCALE" --activate
fi
wp option update timezone_string "$TIMEZONE"
wp rewrite structure '/%postname%/' --hard
retry 3 wp plugin install woocommerce --version="$WOOCOMMERCE_VERSION" --activate
if [ "$DEFAULT_LOCALE" != "en_US" ]; then
	retry 3 wp language plugin install woocommerce "$DEFAULT_LOCALE"
fi
# Bundled sample plugins we do not use: unused code is attack surface.
wp plugin delete akismet hello
wp theme activate "$THEME_SLUG"
wp plugin activate "$PLUGIN_SLUG"

scripts/configure.sh

echo "Done: $WP_URL/wp-admin  login: admin  password: $ADMIN_PASS"
