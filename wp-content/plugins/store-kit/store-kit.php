<?php
/**
 * Plugin Name: Store Kit
 * Description: Business logic of the store (catalog, checkout, integrations). Presentation lives in the theme.
 * Domain Path: /languages
 * Version: 0.1.0
 * Requires at least: 6.5
 * Requires PHP: 8.1
 * Text Domain: store-kit
 *
 * @package StoreKit
 */

namespace StoreKit;

defined( 'ABSPATH' ) || exit;

const VERSION = '0.1.0';

require_once __DIR__ . '/includes/class-compat.php';
require_once __DIR__ . '/includes/class-settings.php';
require_once __DIR__ . '/includes/class-contactform.php';
require_once __DIR__ . '/includes/class-mailer.php';
require_once __DIR__ . '/includes/class-wishlist.php';
require_once __DIR__ . '/includes/class-compare.php';
require_once __DIR__ . '/includes/class-filters.php';
require_once __DIR__ . '/includes/class-recent.php';
require_once __DIR__ . '/includes/class-stickycart.php';
require_once __DIR__ . '/includes/class-salebadge.php';
require_once __DIR__ . '/includes/class-addconfirmation.php';
require_once __DIR__ . '/includes/class-quantitystepper.php';
require_once __DIR__ . '/includes/class-shippingprogress.php';
require_once __DIR__ . '/includes/class-emptycart.php';
require_once __DIR__ . '/includes/class-backtotop.php';
require_once __DIR__ . '/includes/class-imagelightbox.php';
require_once __DIR__ . '/includes/class-stock.php';
require_once __DIR__ . '/includes/class-suggest.php';

Compat::init( __FILE__ );
Settings::init();
ContactForm::init();
Mailer::init();
BackToTop::init();
ImageLightbox::init();

/*
 * The storefront features read products, carts and WooCommerce pages, and some of them answer REST requests or
 * shortcodes on their own, so without WooCommerce they would end in a fatal error. They start only once it is loaded
 * (plugins load alphabetically, so WooCommerce is not defined yet while this file runs).
 */
add_action(
	'plugins_loaded',
	static function (): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		Wishlist::init();
		Compare::init();
		Filters::init();
		Recent::init();
		StickyCart::init();
		Stock::init();
		SaleBadge::init();
		ShippingProgress::init();
		QuantityStepper::init();
		AddConfirmation::init();
		EmptyCart::init();
		Suggest::init();
	}
);

// Early on init: the settings fields are registered on acf/init (init priority 5) and need the translations.
add_action(
	'init',
	static function (): void {
		load_plugin_textdomain( 'store-kit', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	},
	1
);
