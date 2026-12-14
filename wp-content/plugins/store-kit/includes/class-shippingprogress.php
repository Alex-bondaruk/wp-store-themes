<?php
/**
 * Free shipping progress: how much is left to reach the free delivery threshold.
 *
 * @package StoreKit
 */

namespace StoreKit;

defined( 'ABSPATH' ) || exit;

/**
 * Renders a short notice and a progress bar above the cart (spec 0019) from the shop's own free shipping method.
 */
class ShippingProgress {

	public const THEME_SUPPORT = 'storekit-shipping-progress';

	/**
	 * Registers the shortcode and the classic hook (inside the cart form, which WooCommerce refreshes after an update).
	 *
	 * @return void
	 */
	public static function init(): void {
		add_shortcode( 'storekit_shipping_progress', array( self::class, 'render' ) );
		add_action( 'woocommerce_before_cart_table', array( self::class, 'print_notice' ) );
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue_block_script' ) );
	}

	/**
	 * Block themes, cart page only: the block cart updates in the browser, so a small script keeps the notice in
	 * step with the cart data (classic themes refresh the whole cart form and need no script).
	 *
	 * @return void
	 */
	public static function enqueue_block_script(): void {
		if ( ! current_theme_supports( self::THEME_SUPPORT ) || ! wp_is_block_theme() || ! function_exists( 'is_cart' ) || ! is_cart() ) {
			return;
		}
		$rule = self::lookup();
		if ( ! $rule ) {
			return;
		}
		wp_enqueue_script(
			'storekit-shipping-progress',
			plugins_url( 'assets/js/shipping-progress.js', dirname( __DIR__ ) . '/store-kit.php' ),
			array( 'wp-data', 'wc-blocks-data-store' ),
			VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
		wp_add_inline_script(
			'storekit-shipping-progress',
			'window.storekitShipping = ' . wp_json_encode(
				array(
					'threshold'       => $rule['threshold'],
					'ignoreDiscounts' => $rule['ignore_discounts'],
					'inclTax'         => (bool) self::cart()?->display_prices_including_tax(),
					/* translators: %s: formatted amount still missing. */
					'add'             => __( 'Add %s more for free delivery', 'store-kit' ),
					'reached'         => __( 'Free delivery is included', 'store-kit' ),
				)
			) . ';',
			'before'
		);
	}

	/**
	 * Prints the notice (classic themes).
	 *
	 * @return void
	 */
	public static function print_notice(): void {
		echo self::render(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in render().
	}

	/**
	 * Share of the threshold already reached, an integer from 0 to 100.
	 *
	 * @param float $subtotal  Cart amount that counts towards free shipping.
	 * @param float $threshold Minimum amount for free shipping.
	 * @return int
	 */
	public static function share( float $subtotal, float $threshold ): int {
		if ( $threshold <= 0 ) {
			return 0;
		}
		return (int) max( 0, min( 100, floor( $subtotal / $threshold * 100 ) ) );
	}

	/**
	 * Amount still missing, never negative.
	 *
	 * @param float $subtotal  Cart amount that counts towards free shipping.
	 * @param float $threshold Minimum amount for free shipping.
	 * @return float
	 */
	public static function remaining( float $subtotal, float $threshold ): float {
		return max( 0.0, $threshold - $subtotal );
	}

	/**
	 * The cart, or null outside a shopper request (admin, REST, CLI) where WooCommerce has not loaded one.
	 *
	 * @return \WC_Cart|null
	 */
	private static function cart(): ?\WC_Cart {
		if ( ! function_exists( 'WC' ) ) {
			return null;
		}
		/**
		 * WooCommerce types the cart as always present; it is null outside shopper requests.
		 *
		 * @var \WC_Cart|null $cart
		 */
		$cart = WC()->cart;
		return $cart;
	}

	/**
	 * The minimum amount of the free shipping method in the customer's zone, or null when there is none.
	 *
	 * @return array{threshold: float, ignore_discounts: bool}|null
	 */
	public static function lookup(): ?array {
		$cart = self::cart();
		if ( ! $cart || ! class_exists( '\WC_Shipping_Zones' ) ) {
			return null;
		}
		$packages = $cart->get_shipping_packages();
		if ( empty( $packages ) ) {
			return null;
		}
		$zone = \WC_Shipping_Zones::get_zone_matching_package( reset( $packages ) );
		foreach ( $zone->get_shipping_methods( true ) as $method ) {
			if ( 'free_shipping' !== $method->id ) {
				continue;
			}
			$requires = (string) $method->get_option( 'requires' );
			if ( ! in_array( $requires, array( 'min_amount', 'either', 'both' ), true ) ) {
				continue;
			}
			$threshold = (float) $method->get_option( 'min_amount' );
			if ( $threshold > 0 ) {
				return array(
					'threshold'        => $threshold,
					'ignore_discounts' => 'yes' === $method->get_option( 'ignore_discounts' ),
				);
			}
		}
		return null;
	}

	/**
	 * The cart amount that counts, mirroring WooCommerce's own free shipping check.
	 *
	 * @param bool $ignore_discounts Whether coupons are ignored.
	 * @return float
	 */
	public static function cart_amount( bool $ignore_discounts ): float {
		$cart = self::cart();
		if ( ! $cart ) {
			return 0.0;
		}
		$total = (float) $cart->get_displayed_subtotal();
		if ( ! $ignore_discounts ) {
			$total -= (float) $cart->get_discount_total();
			if ( $cart->display_prices_including_tax() ) {
				$total -= (float) $cart->get_discount_tax();
			}
		}
		return round( $total, wc_get_price_decimals() );
	}

	/**
	 * The notice markup; empty when the theme has not opted in, the cart is empty or no threshold exists.
	 *
	 * @return string
	 */
	public static function render(): string {
		$cart = self::cart();
		if ( ! current_theme_supports( self::THEME_SUPPORT ) || ! $cart || $cart->is_empty() ) {
			return '';
		}
		$rule = self::lookup();
		if ( ! $rule ) {
			return '';
		}
		$amount  = self::cart_amount( $rule['ignore_discounts'] );
		$share   = self::share( $amount, $rule['threshold'] );
		$missing = self::remaining( $amount, $rule['threshold'] );
		$reached = $missing <= 0;
		if ( $reached ) {
			$text = __( 'Free delivery is included', 'store-kit' );
		} else {
			/* translators: %s: formatted amount still missing. */
			$text = sprintf( __( 'Add %s more for free delivery', 'store-kit' ), wp_strip_all_tags( wc_price( $missing ) ) );
		}
		ob_start();
		?>
		<div class="storekit-shipping<?php echo $reached ? ' storekit-shipping--reached' : ''; ?>" data-reached="<?php echo $reached ? '1' : '0'; ?>">
			<p class="storekit-shipping__text" id="storekit-shipping-text"><?php echo esc_html( $text ); ?></p>
			<div class="storekit-shipping__bar" role="progressbar" aria-labelledby="storekit-shipping-text" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo esc_attr( (string) $share ); ?>">
				<span class="storekit-shipping__fill" style="width: <?php echo esc_attr( (string) $share ); ?>%"></span>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}
}
