<?php
/**
 * Sticky add-to-cart bar: name, price and a button that stay in reach once the real button has scrolled away.
 *
 * @package StoreKit
 */

namespace StoreKit;

defined( 'ABSPATH' ) || exit;

/**
 * Renders the bar on product pages (spec 0016). The script decides when it is visible.
 */
class StickyCart {

	public const HANDLE        = 'storekit-sticky-cart';
	public const THEME_SUPPORT = 'storekit-sticky-cart';

	/**
	 * Registers the shortcode and the place where classic themes print the bar.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_shortcode( 'storekit_sticky_cart', array( self::class, 'render' ) );
		add_action( 'woocommerce_after_single_product', array( self::class, 'print_bar' ) );
	}

	/**
	 * Prints the bar at the end of the product (classic themes).
	 *
	 * @return void
	 */
	public static function print_bar(): void {
		echo self::render(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in render().
	}

	/**
	 * Whether a product gets a bar: purchasable, in stock, and simple or variable.
	 *
	 * @param \WC_Product $product Product.
	 * @return bool
	 */
	public static function applies_to( $product ): bool {
		return $product->is_purchasable() && $product->is_in_stock() && $product->is_type( array( 'simple', 'variable' ) );
	}

	/**
	 * The bar markup; empty when the theme has not opted in, the page is not a product or the product cannot be bought.
	 *
	 * @return string
	 */
	public static function render(): string {
		if ( ! current_theme_supports( self::THEME_SUPPORT ) || ! function_exists( 'is_product' ) || ! is_product() ) {
			return '';
		}
		$product = wc_get_product( get_the_ID() );
		if ( ! $product || ! self::applies_to( $product ) ) {
			return '';
		}
		$variable = $product->is_type( 'variable' );
		wp_enqueue_script(
			self::HANDLE,
			plugins_url( 'assets/js/sticky-cart.js', dirname( __DIR__ ) . '/store-kit.php' ),
			array(),
			VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
		ob_start();
		?>
		<div class="storekit-sticky" role="region" aria-label="<?php esc_attr_e( 'Quick purchase', 'store-kit' ); ?>" hidden
			data-storekit-sticky data-type="<?php echo $variable ? 'variable' : 'simple'; ?>">
			<span class="storekit-sticky__name"><?php echo esc_html( $product->get_name() ); ?></span>
			<span class="storekit-sticky__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			<button type="button" class="storekit-sticky__button" data-storekit-sticky-button>
				<?php echo $variable ? esc_html__( 'Choose options', 'store-kit' ) : esc_html__( 'Add to cart', 'store-kit' ); ?>
			</button>
		</div>
		<?php
		return (string) ob_get_clean();
	}
}
