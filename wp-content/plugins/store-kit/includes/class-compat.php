<?php
/**
 * Compatibility declarations for WooCommerce features.
 *
 * @package StoreKit
 */

namespace StoreKit;

defined( 'ABSPATH' ) || exit;

/**
 * Tells WooCommerce which of its features this plugin is compatible with.
 */
class Compat {

	/**
	 * Hooks the declarations. Must run on before_woocommerce_init.
	 *
	 * @param string $plugin_file Main plugin file (the one with the plugin header).
	 * @return void
	 */
	public static function init( string $plugin_file ): void {
		// Review avatars come from Gravatar, a third-party service: every product page with a review would send the
		// visitor's address to it. Avatars stay off in every theme (no external requests).
		add_filter( 'pre_option_show_avatars', '__return_zero' );
		add_filter( 'woocommerce_product_add_to_cart_description', array( self::class, 'label_in_name' ), 10, 2 );
		add_action(
			'before_woocommerce_init',
			static function () use ( $plugin_file ): void {
				self::declare_hpos( $plugin_file );
			}
		);
	}

	/**
	 * Declares compatibility with High-Performance Order Storage (HPOS).
	 * The plugin does not read or write orders directly, so it is safe.
	 *
	 * @param string $plugin_file Main plugin file.
	 * @return bool True when the declaration was sent to WooCommerce.
	 */
	public static function declare_hpos( string $plugin_file ): bool {
		if ( ! class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			return false; // WooCommerce is not active or too old.
		}

		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', $plugin_file, true );

		return true;
	}

	/**
	 * Makes the accessible name of a catalog button start with its visible text (WCAG 2.5.3 Label in Name).
	 * WooCommerce builds the label and the text from separate strings, and some translations drift apart
	 * ("Select options for ..." against "Choose options"), which a screen-reader user hears as a different button.
	 * The description feeds the classic loop, the product button block and the Store API alike.
	 *
	 * @param string      $description Description WooCommerce built.
	 * @param \WC_Product $product     Product.
	 * @return string
	 */
	public static function label_in_name( string $description, $product ): string {
		return sprintf( '%1$s: %2$s', $product->add_to_cart_text(), $product->get_name() );
	}
}
