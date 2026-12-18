<?php
/**
 * Product comparison: a control on products, a bar with the count and a Compare page. The list lives in the browser.
 *
 * @package StoreKit
 */

namespace StoreKit;

defined( 'ABSPATH' ) || exit;

/**
 * Renders the compare control, the compare bar and the comparison table (spec 0012).
 */
class Compare {

	public const MAX_ITEMS = 4;
	public const HANDLE    = 'storekit-compare';
	public const PAGE_SLUG = 'compare';

	/** A theme opts in with add_theme_support( 'storekit-compare' ) once it styles the control, the bar and the table. */
	public const THEME_SUPPORT = 'storekit-compare';

	/**
	 * Registers the shortcode and the product control hooks.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_shortcode( 'storekit_compare', array( self::class, 'render_page' ) );
		add_action( 'woocommerce_after_shop_loop_item', array( self::class, 'render_button' ), 16 );
		add_action( 'woocommerce_single_product_summary', array( self::class, 'render_button' ), 36 );
		add_action( 'wp_footer', array( self::class, 'render_bar' ) );
	}

	/**
	 * Turns a comma separated list into unique positive product IDs, at most MAX_ITEMS.
	 *
	 * @param mixed $raw Raw value, normally the `ids` query argument.
	 * @return int[]
	 */
	public static function parse_ids( $raw ): array {
		return array_slice( Wishlist::parse_ids( $raw ), 0, self::MAX_ITEMS );
	}

	/**
	 * Loads the script on the pages that use the comparison.
	 *
	 * @return void
	 */
	private static function enqueue(): void {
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
			plugins_url( 'assets/js/compare.js', dirname( __DIR__ ) . '/store-kit.php' ),
			array( 'storekit-store' ),
			VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}

	/**
	 * Prints the compare control for the current product (classic themes, through WooCommerce hooks).
	 *
	 * @return void
	 */
	public static function render_button(): void {
		global $product;
		if ( $product instanceof \WC_Product ) {
			echo self::button( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in button().
		}
	}

	/**
	 * Returns the compare control markup for a product; empty when the theme has not opted in.
	 *
	 * @param \WC_Product $product Product.
	 * @return string
	 */
	public static function button( \WC_Product $product ): string {
		if ( ! current_theme_supports( self::THEME_SUPPORT ) ) {
			return '';
		}
		self::enqueue();
		ob_start();
		?>
		<button type="button" class="storekit-compare-button" data-storekit-compare="<?php echo esc_attr( (string) $product->get_id() ); ?>" aria-pressed="false" aria-label="<?php /* translators: %s: product name. */ echo esc_attr( sprintf( __( 'Compare: %s', 'store-kit' ), $product->get_name() ) ); ?>">
			<span class="storekit-compare-button__text"><?php esc_html_e( 'Compare', 'store-kit' ); ?></span>
		</button>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * Address of the Compare page in the current language.
	 *
	 * @return string
	 */
	public static function page_url(): string {
		$page = get_page_by_path( self::PAGE_SLUG );
		$id   = $page ? (int) $page->ID : 0;
		if ( $id && function_exists( 'pll_get_post' ) ) {
			$translated = (int) pll_get_post( $id );
			$id         = $translated ? $translated : $id;
		}
		return $id ? (string) get_permalink( $id ) : home_url( '/' . self::PAGE_SLUG . '/' );
	}

	/**
	 * Tells whether the current page is the Compare page, in any language.
	 *
	 * The translated page has its own slug (compare-en), so the slug alone only finds the default language.
	 *
	 * @return bool
	 */
	public static function is_compare_page(): bool {
		if ( is_page( self::PAGE_SLUG ) ) {
			return true;
		}
		$page = get_page_by_path( self::PAGE_SLUG );
		if ( ! $page || ! function_exists( 'pll_get_post_translations' ) ) {
			return false;
		}

		return is_page( array_map( 'intval', array_values( (array) pll_get_post_translations( $page->ID ) ) ) );
	}

	/**
	 * Prints the compare bar once, when a control was rendered on the page.
	 *
	 * @return void
	 */
	public static function render_bar(): void {
		if ( ! wp_script_is( self::HANDLE, 'enqueued' ) || self::is_compare_page() ) {
			return;
		}
		?>
		<div class="storekit-compare-bar" role="region" aria-label="<?php esc_attr_e( 'Product comparison', 'store-kit' ); ?>" data-storekit-compare-bar hidden
			data-limit-text="<?php /* translators: %d: maximum number of products. */ echo esc_attr( sprintf( __( 'You can compare up to %d products. Remove one to add another.', 'store-kit' ), self::MAX_ITEMS ) ); ?>"
			data-endpoint="<?php echo esc_url( rest_url( Wishlist::REST_NS . Wishlist::REST_PATH ) ); ?>"
			data-remove-text="<?php /* translators: %s: product name. */ echo esc_attr( __( 'Remove %s from the comparison', 'store-kit' ) ); ?>"
			data-count-text="<?php /* translators: %s: number of products in the comparison. */ esc_attr_e( 'Products to compare: %s', 'store-kit' ); ?>">
			<ul class="storekit-compare-bar__items" data-storekit-compare-items></ul>
			<p class="storekit-compare-bar__count" data-storekit-compare-count-text></p>
			<a class="storekit-compare-bar__link" href="<?php echo esc_url( self::page_url() ); ?>" data-storekit-compare-link><?php esc_html_e( 'Compare products', 'store-kit' ); ?></a>
			<button type="button" class="storekit-compare-bar__clear" data-storekit-compare-clear><?php esc_html_e( 'Clear comparison', 'store-kit' ); ?></button>
			<p class="storekit-compare-bar__message" role="status" data-storekit-compare-message></p>
		</div>
		<?php
	}

	/**
	 * Renders the Compare page: a table built on the server from the product IDs in the address.
	 *
	 * @return string
	 */
	public static function render_page(): string {
		self::enqueue();
		// Read only; the IDs are validated and only published products are shown.
		$raw      = isset( $_GET['ids'] ) ? sanitize_text_field( wp_unslash( $_GET['ids'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$products = array();
		foreach ( self::parse_ids( $raw ) as $id ) {
			$product = wc_get_product( $id );
			if ( $product instanceof \WC_Product && 'publish' === get_post_status( $id ) ) {
				$products[] = $product;
			}
		}
		$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
		ob_start();
		?>
		<div class="storekit-compare" tabindex="-1" data-storekit-compare-page data-base="<?php echo esc_url( self::page_url() ); ?>">
			<?php if ( ! $products ) : ?>
				<div class="storekit-compare__empty" data-storekit-compare-empty>
					<p><?php esc_html_e( 'You have not chosen any products to compare.', 'store-kit' ); ?></p>
					<a class="storekit-compare__shop" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Go to the shop', 'store-kit' ); ?></a>
				</div>
			<?php else : ?>
				<?php if ( 1 === count( $products ) ) : ?>
					<p class="storekit-compare__hint"><?php esc_html_e( 'Add at least one more product to compare.', 'store-kit' ); ?></p>
				<?php endif; ?>
				<?php if ( count( $products ) > 1 ) : ?>
					<label class="storekit-compare__diff">
						<input type="checkbox" data-storekit-compare-diff>
						<?php esc_html_e( 'Show only differences', 'store-kit' ); ?>
					</label>
				<?php endif; ?>
				<?php echo self::table( $products ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in table(). ?>
			<?php endif; ?>
			<noscript><p><?php esc_html_e( 'The comparison needs JavaScript to remember your products.', 'store-kit' ); ?></p></noscript>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * Rows of the table: label and one value per product. Attributes are the union over the products.
	 *
	 * @param \WC_Product[] $products Products in column order.
	 * @return array<int, array{label: string, values: string[]}>
	 */
	public static function rows( array $products ): array {
		$rows   = array();
		$prices = array();
		$stock  = array();
		foreach ( $products as $product ) {
			$prices[] = (string) $product->get_price_html();
			$stock[]  = $product->is_in_stock() ? __( 'In stock', 'store-kit' ) : __( 'Out of stock', 'store-kit' );
		}
		$rows[] = array(
			'label'  => __( 'Price', 'store-kit' ),
			'values' => $prices,
		);
		$rows[] = array(
			'label'  => __( 'Availability', 'store-kit' ),
			'values' => $stock,
		);

		$labels = array();
		foreach ( $products as $product ) {
			foreach ( $product->get_attributes() as $key => $attribute ) {
				if ( $attribute instanceof \WC_Product_Attribute && $attribute->get_visible() ) {
					$labels[ (string) $key ] = wc_attribute_label( $attribute->get_name(), $product );
				}
			}
		}
		foreach ( $labels as $key => $label ) {
			$values = array();
			foreach ( $products as $product ) {
				$value    = $product->get_attribute( $key );
				$values[] = '' === $value ? '—' : $value;
			}
			$rows[] = array(
				'label'  => $label,
				'values' => $values,
			);
		}
		return $rows;
	}

	/**
	 * The comparison table markup.
	 *
	 * @param \WC_Product[] $products Products in column order.
	 * @return string
	 */
	private static function table( array $products ): string {
		$ids = array_map(
			static function ( \WC_Product $product ): int {
				return $product->get_id();
			},
			$products
		);
		ob_start();
		?>
		<div class="storekit-compare__scroll" role="region" tabindex="0" aria-label="<?php esc_attr_e( 'Product comparison table', 'store-kit' ); ?>">
			<table class="storekit-compare__table">
				<caption class="screen-reader-text"><?php esc_html_e( 'Product comparison', 'store-kit' ); ?></caption>
				<thead>
					<tr>
						<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Feature', 'store-kit' ); ?></span></th>
						<?php foreach ( $products as $product ) : ?>
							<th scope="col" class="storekit-compare__product" data-product-id="<?php echo esc_attr( (string) $product->get_id() ); ?>">
								<a class="storekit-compare__image" href="<?php echo esc_url( (string) get_permalink( $product->get_id() ) ); ?>" tabindex="-1" aria-hidden="true"><?php echo wp_kses_post( $product->get_image( 'woocommerce_thumbnail' ) ); ?></a>
								<a class="storekit-compare__title" href="<?php echo esc_url( (string) get_permalink( $product->get_id() ) ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
								<button type="button" class="storekit-compare__remove" data-storekit-compare-remove="<?php echo esc_attr( (string) $product->get_id() ); ?>" data-ids="<?php echo esc_attr( implode( ',', $ids ) ); ?>" aria-label="<?php /* translators: %s: product name. */ echo esc_attr( sprintf( __( 'Remove %s from the comparison', 'store-kit' ), $product->get_name() ) ); ?>"><?php esc_html_e( 'Remove', 'store-kit' ); ?></button>
							</th>
						<?php endforeach; ?>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( self::rows( $products ) as $row ) : ?>
						<tr data-storekit-compare-row>
							<th scope="row"><?php echo esc_html( $row['label'] ); ?></th>
							<?php foreach ( $row['values'] as $value ) : ?>
								<td><?php echo wp_kses_post( $value ); ?></td>
							<?php endforeach; ?>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php
		return (string) ob_get_clean();
	}
}
