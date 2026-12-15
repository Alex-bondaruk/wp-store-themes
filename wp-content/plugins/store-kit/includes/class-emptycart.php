<?php
/**
 * Empty cart suggestions: recently viewed products under the empty cart message.
 *
 * @package StoreKit
 */

namespace StoreKit;

defined( 'ABSPATH' ) || exit;

/**
 * Prints a hidden section on the empty cart that the script fills from the browser history (spec 0022).
 */
class EmptyCart {

	public const MAX_ITEMS     = 4;
	public const HANDLE        = 'storekit-empty-cart';
	public const THEME_SUPPORT = 'storekit-empty-cart';

	/**
	 * Registers the hook that WooCommerce fires after its empty cart message and shop button.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_shortcode( 'storekit_empty_cart', array( self::class, 'render' ) );
		add_action( 'woocommerce_cart_is_empty', array( self::class, 'print_section' ), 30 );
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue' ) );
	}

	/**
	 * Loads the script on the classic cart page, also while the cart still has items: removing the last one
	 * swaps in the empty cart without a reload, and the script then fills the new section.
	 *
	 * @return void
	 */
	public static function enqueue(): void {
		if ( ! current_theme_supports( self::THEME_SUPPORT ) || ! function_exists( 'is_cart' ) || ! is_cart() ) {
			return;
		}
		wp_register_script(
			'storekit-store',
			plugins_url( 'assets/js/store.js', dirname( __DIR__ ) . '/store-kit.php' ),
			array(),
			VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
		wp_enqueue_script(
			self::HANDLE,
			plugins_url( 'assets/js/empty-cart.js', dirname( __DIR__ ) . '/store-kit.php' ),
			// The block cart has no jQuery events; its script follows the cart store instead.
			wp_is_block_theme() ? array( 'storekit-store', 'wp-data' ) : array( 'storekit-store', 'jquery' ),
			VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}

	/**
	 * Prints the section for classic themes.
	 *
	 * @return void
	 */
	public static function print_section(): void {
		echo self::render(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in render().
	}

	/**
	 * The section markup; empty when the theme has not opted in or the page is not the cart.
	 *
	 * @return string
	 */
	public static function render(): string {
		if ( ! current_theme_supports( self::THEME_SUPPORT ) || ! function_exists( 'is_cart' ) || ! is_cart() ) {
			return '';
		}
		ob_start();
		?>
		<section class="storekit-recent storekit-recent--cart" aria-labelledby="storekit-empty-cart-title" hidden data-storekit-empty-cart<?php echo wp_is_block_theme() ? ' data-block' : ''; ?>
			data-endpoint="<?php echo esc_url( rest_url( Wishlist::REST_NS . Wishlist::REST_PATH ) ); ?>" data-max="<?php echo esc_attr( (string) self::MAX_ITEMS ); ?>">
			<div class="storekit-recent__head">
				<h2 id="storekit-empty-cart-title" class="storekit-recent__title"><?php esc_html_e( 'Recently viewed', 'store-kit' ); ?></h2>
			</div>
			<div class="storekit-recent__scroll" role="region" tabindex="0" aria-label="<?php esc_attr_e( 'Recently viewed products', 'store-kit' ); ?>">
				<ul class="storekit-recent__list" data-storekit-empty-cart-list></ul>
			</div>
		</section>
		<?php
		return (string) ob_get_clean();
	}
}
