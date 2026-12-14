<?php
/**
 * Quantity stepper: minus and plus buttons around the quantity field.
 *
 * @package StoreKit
 */

namespace StoreKit;

defined( 'ABSPATH' ) || exit;

/**
 * Loads the script that wraps `input.qty` with 44 px buttons (spec 0020). The field stays the source of truth.
 */
class QuantityStepper {

	public const THEME_SUPPORT = 'storekit-quantity';

	public const HANDLE = 'storekit-quantity-stepper';

	/**
	 * Registers the script loader.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue' ) );
	}

	/**
	 * Whether the current page has a quantity field the script should enhance.
	 *
	 * The block cart has its own stepper, so only classic carts and product pages count.
	 *
	 * @return bool
	 */
	public static function applies(): bool {
		if ( ! current_theme_supports( self::THEME_SUPPORT ) ) {
			return false;
		}
		if ( function_exists( 'is_product' ) && is_product() ) {
			return true;
		}
		return function_exists( 'is_cart' ) && is_cart() && ! wp_is_block_theme();
	}

	/**
	 * Enqueues the script with its strings.
	 *
	 * @return void
	 */
	public static function enqueue(): void {
		if ( ! self::applies() ) {
			return;
		}
		wp_enqueue_script(
			self::HANDLE,
			plugins_url( 'assets/js/quantity-stepper.js', dirname( __DIR__ ) . '/store-kit.php' ),
			array(),
			VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
		wp_add_inline_script(
			self::HANDLE,
			'window.storekitQuantity = ' . wp_json_encode(
				array(
					'decrease' => __( 'Decrease quantity', 'store-kit' ),
					'increase' => __( 'Increase quantity', 'store-kit' ),
					'group'    => __( 'Quantity', 'store-kit' ),
				)
			) . ';',
			'before'
		);
	}
}
