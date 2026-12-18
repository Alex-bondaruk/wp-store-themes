<?php
/**
 * Stock notice: one clear line under the price on the product page.
 *
 * @package StoreKit
 */

namespace StoreKit;

defined( 'ABSPATH' ) || exit;

/**
 * Renders "In stock", "Only N left" or "Out of stock" (spec 0017) from what WooCommerce already knows.
 */
class Stock {

	public const THEME_SUPPORT = 'storekit-stock';

	/**
	 * Registers the shortcode, the classic hook and the removal of WooCommerce's own stock line.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_shortcode( 'storekit_stock', array( self::class, 'render' ) );
		add_action( 'woocommerce_single_product_summary', array( self::class, 'print_notice' ), 11 );
		add_filter( 'woocommerce_get_stock_html', array( self::class, 'drop_default_line' ), 10, 2 );
	}

	/**
	 * Prints the notice after the price (classic themes).
	 *
	 * @return void
	 */
	public static function print_notice(): void {
		echo self::render(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in render().
	}

	/**
	 * Hides WooCommerce's own stock line when the theme shows this notice, so there is one statement.
	 *
	 * A variation keeps its line: the notice describes the product, while the line under the
	 * variation selector is the only place that tells the stock of the chosen variation.
	 *
	 * @param string $html    Stock line.
	 * @param mixed  $product Product the line is for.
	 * @return string
	 */
	public static function drop_default_line( $html, $product = null ): string {
		if ( $product instanceof \WC_Product_Variation ) {
			return (string) $html;
		}

		return current_theme_supports( self::THEME_SUPPORT ) ? '' : (string) $html;
	}

	/**
	 * The state of a product and the quantity to show (only when the stock is low and counted).
	 *
	 * @param \WC_Product $product Product.
	 * @return array{state: string, quantity: int|null}
	 */
	public static function state( $product ): array {
		if ( ! $product->is_in_stock() ) {
			return array(
				'state'    => 'out',
				'quantity' => null,
			);
		}
		if ( $product->is_on_backorder() ) {
			return array(
				'state'    => 'backorder',
				'quantity' => null,
			);
		}
		$quantity  = $product->managing_stock() ? $product->get_stock_quantity() : null;
		$threshold = (int) $product->get_low_stock_amount();
		if ( null !== $quantity && $threshold > 0 && (int) $quantity <= $threshold ) {
			return array(
				'state'    => 'low',
				'quantity' => max( 0, (int) $quantity ),
			);
		}
		return array(
			'state'    => 'in-stock',
			'quantity' => null,
		);
	}

	/**
	 * The notice markup; empty when the theme has not opted in or the page is not a product.
	 *
	 * @return string
	 */
	public static function render(): string {
		if ( ! current_theme_supports( self::THEME_SUPPORT ) || ! function_exists( 'is_product' ) || ! is_product() ) {
			return '';
		}
		$product = wc_get_product( get_the_ID() );
		if ( ! $product ) {
			return '';
		}
		$info = self::state( $product );
		switch ( $info['state'] ) {
			case 'out':
				$text = __( 'Out of stock', 'store-kit' );
				break;
			case 'backorder':
				$text = __( 'Available on backorder', 'store-kit' );
				break;
			case 'low':
				/* translators: %d: units left. */
				$text = sprintf( _n( 'Only %d left', 'Only %d left', (int) $info['quantity'], 'store-kit' ), (int) $info['quantity'] );
				break;
			default:
				$text = __( 'In stock', 'store-kit' );
		}
		ob_start();
		?>
		<p class="storekit-stock storekit-stock--<?php echo esc_attr( $info['state'] ); ?>" data-state="<?php echo esc_attr( $info['state'] ); ?>">
			<svg class="storekit-stock__icon" width="16" height="16" viewBox="0 0 16 16" aria-hidden="true" focusable="false">
				<?php if ( 'out' === $info['state'] ) : ?>
					<path d="M4 4l8 8M12 4l-8 8" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
				<?php elseif ( 'low' === $info['state'] || 'backorder' === $info['state'] ) : ?>
					<path d="M8 3v6M8 12.5v.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
				<?php else : ?>
					<path d="M3 8.5l3.2 3.2L13 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
				<?php endif; ?>
			</svg>
			<span class="storekit-stock__text"><?php echo esc_html( $text ); ?></span>
		</p>
		<?php
		return (string) ob_get_clean();
	}
}
