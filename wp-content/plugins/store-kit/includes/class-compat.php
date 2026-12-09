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
}
