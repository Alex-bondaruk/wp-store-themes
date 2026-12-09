<?php
/**
 * Recently viewed products: a row of cards under the product page. The history lives in the browser.
 *
 * @package StoreKit
 */

namespace StoreKit;

defined( 'ABSPATH' ) || exit;

/**
 * Renders the "Recently viewed" section (spec 0014). The script records the page's product and fills the row.
 */
class Recent {

	public const MAX_ITEMS     = 8;
	public const HANDLE        = 'storekit-recent';
	public const THEME_SUPPORT = 'storekit-recent';

	/**
	 * Registers the shortcode and the place where classic themes show the section.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_shortcode( 'storekit_recent', array( self::class, 'render' ) );
		add_action( 'woocommerce_after_single_product_summary', array( self::class, 'print_section' ), 25 );
	}

	/**
	 * Prints the section where WooCommerce shows the product page extras (classic themes).
	 *
	 * @return void
	 */
	public static function print_section(): void {
		echo self::render(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in render().
	}

	/**
	 * The section markup; empty when the theme has not opted in or the page is not a product.
	 *
	 * @return string
	 */
	public static function render(): string {
		if ( ! current_theme_supports( self::THEME_SUPPORT ) || ! function_exists( 'is_product' ) || ! is_product() ) {
			return '';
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
			plugins_url( 'assets/js/recent.js', dirname( __DIR__ ) . '/store-kit.php' ),
			array( 'storekit-store' ),
			VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
		ob_start();
		?>
		<section class="storekit-recent" aria-labelledby="storekit-recent-title" hidden data-storekit-recent="<?php echo esc_attr( (string) get_the_ID() ); ?>"
			data-endpoint="<?php echo esc_url( rest_url( Wishlist::REST_NS . Wishlist::REST_PATH ) ); ?>" data-max="<?php echo esc_attr( (string) self::MAX_ITEMS ); ?>">
			<div class="storekit-recent__head">
				<h2 id="storekit-recent-title" class="storekit-recent__title"><?php esc_html_e( 'Recently viewed', 'store-kit' ); ?></h2>
				<button type="button" class="storekit-recent__clear" data-storekit-recent-clear><?php esc_html_e( 'Clear history', 'store-kit' ); ?></button>
			</div>
			<div class="storekit-recent__scroll" role="region" tabindex="0" aria-label="<?php esc_attr_e( 'Recently viewed products', 'store-kit' ); ?>">
				<ul class="storekit-recent__list" data-storekit-recent-list></ul>
			</div>
		</section>
		<?php
		return (string) ob_get_clean();
	}
}
