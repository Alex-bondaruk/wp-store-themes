<?php
/**
 * Add-to-cart confirmation: a short, announced message after a catalog card adds a product.
 *
 * @package StoreKit
 */

namespace StoreKit;

defined( 'ABSPATH' ) || exit;

/**
 * Prints the live region and loads the script that fills it (spec 0021).
 */
class AddConfirmation {

	public const THEME_SUPPORT = 'storekit-add-confirmation';

	public const HANDLE = 'storekit-add-confirmation';

	/**
	 * Registers the loader and the region.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue' ) );
		add_action( 'wp_footer', array( self::class, 'print_region' ) );
	}

	/**
	 * Whether the page can show product cards that add by ajax. The cart, checkout and account pages cannot.
	 *
	 * @return bool
	 */
	public static function applies(): bool {
		if ( ! current_theme_supports( self::THEME_SUPPORT ) || ! function_exists( 'is_cart' ) ) {
			return false;
		}
		return ! ( is_cart() || is_checkout() || is_account_page() );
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
			plugins_url( 'assets/js/add-confirmation.js', dirname( __DIR__ ) . '/store-kit.php' ),
			wp_is_block_theme() ? array() : array( 'jquery' ),
			VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
		wp_add_inline_script(
			self::HANDLE,
			'window.storekitAdd = ' . wp_json_encode(
				array(
					/* translators: %s: product name. */
					'added'   => __( 'Added to cart: %s', 'store-kit' ),
					'view'    => __( 'View cart', 'store-kit' ),
					'cartUrl' => wc_get_cart_url(),
				)
			) . ';',
			'before'
		);
	}

	/**
	 * Prints the live region. It exists before any add, so the announcement is reliable; while idle it is visually hidden
	 * but not removed.
	 *
	 * @return void
	 */
	public static function print_region(): void {
		if ( ! self::applies() ) {
			return;
		}
		?>
		<div class="storekit-add" role="status" data-storekit-add>
			<span class="storekit-add__text" data-storekit-add-text></span>
			<a class="storekit-add__link" href="<?php echo esc_url( wc_get_cart_url() ); ?>" data-storekit-add-link hidden><?php esc_html_e( 'View cart', 'store-kit' ); ?></a>
		</div>
		<?php
	}
}
