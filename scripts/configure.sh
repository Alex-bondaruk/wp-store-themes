#!/usr/bin/env bash
# Idempotent store setup: plugins, languages, store settings. Values come from project.conf.
# Usage: scripts/configure.sh  (after scripts/install.sh)
set -euo pipefail
cd "$(dirname "$0")/.."
. ./project.conf
. scripts/plugins.sh
. scripts/lib.sh

wp() {
	docker compose run --rm -T \
		-e DEFAULT_LANG -e DEFAULT_LOCALE -e DEFAULT_LANG_NAME -e DEFAULT_LANG_FLAG \
		-e SECOND_LANG -e SECOND_LOCALE -e SECOND_LANG_NAME -e SECOND_LANG_FLAG \
		wpcli wp "$@"
}
export DEFAULT_LANG DEFAULT_LOCALE DEFAULT_LANG_NAME DEFAULT_LANG_FLAG
export SECOND_LANG SECOND_LOCALE SECOND_LANG_NAME SECOND_LANG_FLAG

retry 3 wp plugin install polylang --version="$POLYLANG_VERSION" --activate
retry 3 wp plugin install secure-custom-fields --version="$SCF_VERSION" --activate
wp eval-file - < scripts/setup-languages.php

# Store settings from project.conf.
wp option update woocommerce_default_country "$COUNTRY"
wp option update woocommerce_currency "$CURRENCY"
wp option update woocommerce_currency_pos "$CURRENCY_POS"
wp option update woocommerce_price_thousand_sep "$THOUSAND_SEP"
wp option update woocommerce_price_decimal_sep "$DECIMAL_SEP"
wp option update woocommerce_allowed_countries "specific"
wp option update woocommerce_specific_allowed_countries "[\"$COUNTRY\"]" --format=json
# Fresh WooCommerce stores start in "coming soon" mode, which hides the catalog from visitors (and from E2E).
# This script prepares development and CI stacks only; production launch is a deliberate owner action.
wp option update woocommerce_coming_soon "no"

# WordPress caches the theme pattern list; theme development mode keeps new or edited pattern files visible.
wp config set WP_DEVELOPMENT_MODE theme --type=constant --quiet

# Orders in dedicated tables (HPOS) instead of wp_posts. No compatibility mode.
if [ "$(wp option get woocommerce_custom_orders_table_enabled 2>/dev/null || true)" != "yes" ]; then
	wp wc hpos enable
fi

# Customers can register on the My account page (the account templates show both forms).
wp option update woocommerce_enable_myaccount_registration "yes"

# Classic cart and checkout: most regional plugins (delivery, payment acquirers) work on them;
# the block versions ignore their field filters.
wp post update "$(wp option get woocommerce_cart_page_id)" \
	--post_content='<!-- wp:shortcode -->[woocommerce_cart]<!-- /wp:shortcode -->'
wp post update "$(wp option get woocommerce_checkout_page_id)" \
	--post_content='<!-- wp:shortcode -->[woocommerce_checkout]<!-- /wp:shortcode -->'

# Home: a static page rendered by the theme's front-page.php template.
if [ -z "$(wp post list --post_type=page --name=home --field=ID)" ]; then
	wp post create --post_type=page --post_status=publish --post_title="Home" --post_name=home
fi
wp option update show_on_front page
wp option update page_on_front "$(wp post list --post_type=page --name=home --field=ID)"
