<?php
/**
 * Sale badge with the discount in percent.
 *
 * @package StoreKit
 */

namespace StoreKit;

defined( 'ABSPATH' ) || exit;

/**
 * Replaces WooCommerce's "Sale!" text with "-20%" (spec 0018) on themes that opt in.
 */
class SaleBadge {

	public const THEME_SUPPORT = 'storekit-sale-percent';

	/**
	 * Hooks the badge text.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_filter( 'woocommerce_sale_flash', array( self::class, 'filter_badge' ), 10, 3 );
		// The block themes print the badge with a block that does not use the filter above.
		add_filter( 'render_block_woocommerce/product-sale-badge', array( self::class, 'filter_block' ), 10, 3 );
	}

	/**
	 * The discount in whole percent, from 0 (no discount or less than half a percent) to 99.
	 *
	 * @param float $regular Regular price.
	 * @param float $sale    Sale price.
	 * @return int
	 */
	public static function percent( float $regular, float $sale ): int {
		if ( $regular <= 0 || $sale < 0 || $sale >= $regular ) {
			return 0;
		}
		return (int) min( 99, max( 0, round( ( $regular - $sale ) / $regular * 100 ) ) );
	}

	/**
	 * The largest discount of a product: its own for a simple product, the best variation for a variable one.
	 *
	 * @param \WC_Product $product Product.
	 * @return int
	 */
	public static function best_percent( $product ): int {
		if ( ! $product instanceof \WC_Product_Variable ) {
			return self::percent( (float) $product->get_regular_price(), (float) $product->get_sale_price() );
		}
		$prices  = $product->get_variation_prices( true );
		$regular = isset( $prices['regular_price'] ) && is_array( $prices['regular_price'] ) ? $prices['regular_price'] : array();
		$sale    = isset( $prices['price'] ) && is_array( $prices['price'] ) ? $prices['price'] : array();
		$best    = 0;
		foreach ( $regular as $id => $regular_price ) {
			if ( isset( $sale[ $id ] ) ) {
				$best = max( $best, self::percent( (float) $regular_price, (float) $sale[ $id ] ) );
			}
		}
		return $best;
	}

	/**
	 * The badge text: "-20%", "Up to -35%" for a variable product, or plain "Sale" when the discount is negligible.
	 *
	 * @param \WC_Product $product Product.
	 * @return string
	 */
	public static function label( $product ): string {
		$percent = self::best_percent( $product );
		if ( $percent < 1 ) {
			return __( 'Sale', 'store-kit' );
		}
		$text = "\u{2212}" . $percent . '%';
		if ( $product->is_type( 'variable' ) ) {
			/* translators: %s: the largest discount, for example "−35%". */
			return sprintf( __( 'Up to %s', 'store-kit' ), $text );
		}
		return $text;
	}

	/**
	 * Swaps the text of WooCommerce's badge, keeping its markup and class.
	 *
	 * @param string $html    Badge HTML.
	 * @param mixed  $post    Post (unused).
	 * @param mixed  $product Product.
	 * @return string
	 */
	public static function filter_badge( $html, $post, $product ): string {
		if ( ! current_theme_supports( self::THEME_SUPPORT ) || ! $product instanceof \WC_Product ) {
			return (string) $html;
		}
		return '<span class="onsale">' . esc_html( self::label( $product ) ) . '</span>';
	}

	/**
	 * Puts the label into the markup of the product sale badge block (visible text and screen-reader text).
	 *
	 * @param string $html  Block HTML.
	 * @param string $label New label.
	 * @return string
	 */
	public static function swap_block_text( string $html, string $label ): string {
		$escaped = esc_html( $label );
		$html    = (string) preg_replace_callback(
			'#(<span class="wc-block-components-product-sale-badge__text"[^>]*>)[^<]*(</span>)#',
			static fn( array $m ): string => $m[1] . $escaped . $m[2],
			$html
		);
		return (string) preg_replace_callback(
			'#(<span class="screen-reader-text">[^<]*?: )[^<]*(</span>)#',
			static fn( array $m ): string => $m[1] . $escaped . $m[2],
			$html
		);
	}

	/**
	 * Block render filter: swaps the text for the product of the block's post.
	 *
	 * @param string         $html     Block HTML.
	 * @param array          $block    Parsed block (unused).
	 * @param \WP_Block|null $instance Block instance; its context carries the product ID.
	 * @return string
	 */
	public static function filter_block( $html, $block = array(), $instance = null ): string {
		if ( ! current_theme_supports( self::THEME_SUPPORT ) || ! $instance instanceof \WP_Block ) {
			return (string) $html;
		}
		$product = wc_get_product( (int) ( $instance->context['postId'] ?? 0 ) );
		return $product ? self::swap_block_text( (string) $html, self::label( $product ) ) : (string) $html;
	}
}
