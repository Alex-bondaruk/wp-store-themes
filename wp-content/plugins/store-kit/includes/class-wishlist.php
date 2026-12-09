<?php
/**
 * Wishlist: a button on products, a header counter and a page. Guests keep the list in the browser.
 *
 * @package StoreKit
 */

namespace StoreKit;

defined( 'ABSPATH' ) || exit;

/**
 * Renders the wishlist button, counter and page, and serves the product data of a list of IDs.
 */
class Wishlist {

	public const MAX_ITEMS = 50;
	public const HANDLE    = 'storekit-wishlist';
	public const REST_NS   = 'store-kit/v1';
	public const REST_PATH = '/wishlist-items';
	public const PAGE_SLUG = 'wishlist';

	/** A theme opts in with add_theme_support( 'storekit-wishlist' ) once it styles the button and the page. */
	public const THEME_SUPPORT = 'storekit-wishlist';

	/**
	 * Registers the shortcode, the product button hooks and the REST route.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_shortcode( 'storekit_wishlist', array( self::class, 'render_page' ) );
		add_action( 'woocommerce_after_shop_loop_item', array( self::class, 'render_button' ), 15 );
		add_action( 'woocommerce_single_product_summary', array( self::class, 'render_button' ), 35 );
		add_action( 'rest_api_init', array( self::class, 'register_route' ) );
	}

	/**
	 * Turns a comma separated list into unique positive product IDs, at most MAX_ITEMS.
	 *
	 * @param mixed $raw Raw value, normally the `ids` query argument.
	 * @return int[]
	 */
	public static function parse_ids( $raw ): array {
		if ( ! is_string( $raw ) ) {
			return array();
		}
		$ids = array();
		foreach ( explode( ',', $raw ) as $part ) {
			$id = absint( trim( $part ) );
			if ( $id > 0 ) {
				$ids[ $id ] = $id;
			}
			if ( count( $ids ) >= self::MAX_ITEMS ) {
				break;
			}
		}
		return array_values( $ids );
	}

	/**
	 * Loads the script on the pages that use the wishlist.
	 *
	 * @return void
	 */
	private static function enqueue(): void {
		wp_enqueue_script(
			self::HANDLE,
			plugins_url( 'assets/js/wishlist.js', dirname( __DIR__ ) . '/store-kit.php' ),
			array(),
			VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}

	/**
	 * Prints the heart button for the current product.
	 *
	 * @return void
	 */
	public static function render_button(): void {
		global $product;
		if ( ! $product instanceof \WC_Product || ! current_theme_supports( self::THEME_SUPPORT ) ) {
			return;
		}
		self::enqueue();
		$name = $product->get_name();
		?>
		<button type="button" class="storekit-wishlist-button" data-storekit-wishlist="<?php echo esc_attr( (string) $product->get_id() ); ?>" aria-pressed="false" aria-label="<?php /* translators: %s: product name. */ echo esc_attr( sprintf( __( 'Wishlist: %s', 'store-kit' ), $name ) ); ?>">
			<svg class="storekit-wishlist-button__icon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M12 21s-7.5-4.6-9.4-9.2C1.2 8.3 3.2 5 6.6 5c2 0 3.5 1.1 5.4 3.2C13.9 6.1 15.4 5 17.4 5c3.4 0 5.4 3.3 4 6.8C19.5 16.4 12 21 12 21z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
			<span class="storekit-wishlist-button__text"><?php esc_html_e( 'Wishlist', 'store-kit' ); ?></span>
		</button>
		<?php
	}

	/**
	 * Returns the header counter link; a theme prints it where it wants.
	 *
	 * @param string $class_name CSS classes for the link, so the theme can style it like its other header actions.
	 * @return string
	 */
	public static function counter( string $class_name = '' ): string {
		if ( ! current_theme_supports( self::THEME_SUPPORT ) ) {
			return '';
		}
		self::enqueue();
		ob_start();
		?>
		<a class="storekit-wishlist-count <?php echo esc_attr( $class_name ); ?>" href="<?php echo esc_url( self::page_url() ); ?>">
			<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M12 21s-7.5-4.6-9.4-9.2C1.2 8.3 3.2 5 6.6 5c2 0 3.5 1.1 5.4 3.2C13.9 6.1 15.4 5 17.4 5c3.4 0 5.4 3.3 4 6.8C19.5 16.4 12 21 12 21z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
			<span class="screen-reader-text"><?php esc_html_e( 'Wishlist', 'store-kit' ); ?></span>
			<span class="storekit-wishlist-count__num" data-storekit-wishlist-count data-count="0">0</span>
		</a>
		<span class="screen-reader-text" role="status" data-storekit-wishlist-status></span>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * Address of the wishlist page in the current language.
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
	 * Renders the wishlist page shell; the script fills it from the browser's list.
	 *
	 * @return string
	 */
	public static function render_page(): string {
		self::enqueue();
		$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
		ob_start();
		?>
		<div class="storekit-wishlist" tabindex="-1" data-storekit-wishlist-page
			data-endpoint="<?php echo esc_url( rest_url( self::REST_NS . self::REST_PATH ) ); ?>"
			data-remove-label="<?php /* translators: %s: product name. */ esc_attr_e( 'Remove %s from the wishlist', 'store-kit' ); ?>"
			data-remove-text="<?php esc_attr_e( 'Remove', 'store-kit' ); ?>"
			data-loading-text="<?php esc_attr_e( 'Loading your wishlist…', 'store-kit' ); ?>"
			data-error-text="<?php esc_attr_e( 'The wishlist could not be loaded. Please try again.', 'store-kit' ); ?>">
			<p class="storekit-wishlist__loading" data-storekit-wishlist-loading><?php esc_html_e( 'Loading your wishlist…', 'store-kit' ); ?></p>
			<ul class="storekit-wishlist__list" data-storekit-wishlist-list hidden></ul>
			<div class="storekit-wishlist__empty" data-storekit-wishlist-empty hidden>
				<p><?php esc_html_e( 'Your wishlist is empty.', 'store-kit' ); ?></p>
				<a class="storekit-wishlist__shop" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Go to the shop', 'store-kit' ); ?></a>
			</div>
			<noscript><p><?php esc_html_e( 'The wishlist needs JavaScript.', 'store-kit' ); ?></p></noscript>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * Registers the public route that returns product data for a list of IDs.
	 *
	 * @return void
	 */
	public static function register_route(): void {
		register_rest_route(
			self::REST_NS,
			self::REST_PATH,
			array(
				'methods'             => 'GET',
				'callback'            => array( self::class, 'rest_items' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'ids' => array(
						'type'     => 'string',
						'required' => true,
					),
				),
			)
		);
	}

	/**
	 * Returns the published products among the requested IDs. Only catalog data, nothing about the visitor.
	 *
	 * @param \WP_REST_Request $request Request with the `ids` argument.
	 * @return \WP_REST_Response
	 */
	public static function rest_items( \WP_REST_Request $request ): \WP_REST_Response {
		$items = array();
		foreach ( self::parse_ids( $request->get_param( 'ids' ) ) as $id ) {
			$product = wc_get_product( $id );
			if ( ! $product instanceof \WC_Product || 'publish' !== get_post_status( $id ) ) {
				continue;
			}
			$items[] = array(
				'id'               => $id,
				'title'            => $product->get_name(),
				'url'              => get_permalink( $id ),
				'image'            => $product->get_image( 'woocommerce_thumbnail' ),
				'price_html'       => $product->get_price_html(),
				'add_to_cart_url'  => $product->add_to_cart_url(),
				'add_to_cart_text' => $product->add_to_cart_text(),
			);
		}
		return new \WP_REST_Response( array( 'items' => $items ) );
	}
}
