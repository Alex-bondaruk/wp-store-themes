<?php
/**
 * Product image lightbox for themes whose gallery has no PhotoSwipe (Frame).
 *
 * @package StoreKit
 */

namespace StoreKit;

defined( 'ABSPATH' ) || exit;

/**
 * Loads the script that opens the main product image in a native dialog (spec 0025).
 */
class ImageLightbox {

	public const THEME_SUPPORT = 'storekit-image-lightbox';

	public const HANDLE = 'storekit-image-lightbox';

	/**
	 * Registers the loader.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue' ) );
	}

	/**
	 * Whether the page gets the script: single product pages of an opted-in theme.
	 *
	 * @return bool
	 */
	public static function applies(): bool {
		if ( ! current_theme_supports( self::THEME_SUPPORT ) ) {
			return false;
		}
		return function_exists( 'is_product' ) && is_product();
	}

	/**
	 * Enqueues the script with the label of its close button.
	 *
	 * @return void
	 */
	public static function enqueue(): void {
		if ( ! self::applies() ) {
			return;
		}
		wp_enqueue_script(
			self::HANDLE,
			plugins_url( 'assets/js/image-lightbox.js', dirname( __DIR__ ) . '/store-kit.php' ),
			array(),
			VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
		wp_add_inline_script(
			self::HANDLE,
			'window.storekitLightbox = ' . wp_json_encode( array( 'close' => __( 'Close', 'store-kit' ) ) ) . ';',
			'before'
		);
	}
}
