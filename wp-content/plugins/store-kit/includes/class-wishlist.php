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

	public const META_KEY    = 'storekit_wishlist';
	public const AJAX_ACTION = 'storekit_wishlist_save';
	public const NONCE       = 'storekit_wishlist';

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
		add_action( 'wp_ajax_' . self::AJAX_ACTION, array( self::class, 'handle_save' ) );
		add_filter( 'wp_privacy_personal_data_exporters', array( self::class, 'register_exporter' ) );
		add_filter( 'wp_privacy_personal_data_erasers', array( self::class, 'register_eraser' ) );
	}

	/**
	 * Product IDs saved for a customer.
	 *
	 * @param int $user_id User ID.
	 * @return int[]
	 */
	public static function user_ids( int $user_id ): array {
		$saved = get_user_meta( $user_id, self::META_KEY, true );
		return self::parse_ids( is_array( $saved ) ? implode( ',', $saved ) : '' );
	}

	/**
	 * Tells whether a product may be saved to a list and shown by the REST route.
	 *
	 * Only published products qualify: not variations or other posts, and not products
	 * protected by a password, whose title, image and price must stay behind it.
	 *
	 * @param int $id Post ID.
	 * @return bool
	 */
	public static function is_listable( int $id ): bool {
		return 'product' === get_post_type( $id )
			&& 'publish' === get_post_status( $id )
			&& ! post_password_required( $id );
	}

	/**
	 * Saves the list of the logged-in customer. Only IDs of published products are kept.
	 *
	 * @return void
	 */
	public static function handle_save(): void {
		check_ajax_referer( self::NONCE, 'nonce' );
		$user_id = get_current_user_id();
		if ( ! $user_id ) {
			wp_send_json_error( null, 403 );
		}
		// The nonce was checked above.
		$raw = isset( $_POST['ids'] ) ? sanitize_text_field( wp_unslash( $_POST['ids'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$ids = array();
		foreach ( self::parse_ids( $raw ) as $id ) {
			if ( self::is_listable( $id ) ) {
				$ids[] = $id;
			}
		}
		update_user_meta( $user_id, self::META_KEY, $ids );
		wp_send_json_success( array( 'ids' => $ids ) );
	}

	/**
	 * Adds the wishlist to the personal data export.
	 *
	 * @param array<string, mixed> $exporters Registered exporters.
	 * @return array<string, mixed>
	 */
	public static function register_exporter( array $exporters ): array {
		$exporters['store-kit-wishlist'] = array(
			'exporter_friendly_name' => __( 'Wishlist', 'store-kit' ),
			'callback'               => array( self::class, 'export_data' ),
		);
		return $exporters;
	}

	/**
	 * Adds the wishlist to the personal data eraser.
	 *
	 * @param array<string, mixed> $erasers Registered erasers.
	 * @return array<string, mixed>
	 */
	public static function register_eraser( array $erasers ): array {
		$erasers['store-kit-wishlist'] = array(
			'eraser_friendly_name' => __( 'Wishlist', 'store-kit' ),
			'callback'             => array( self::class, 'erase_data' ),
		);
		return $erasers;
	}

	/**
	 * Personal data export callback.
	 *
	 * @param string $email Customer email address.
	 * @return array{data: array<int, array<string, mixed>>, done: bool}
	 */
	public static function export_data( string $email ): array {
		$user = get_user_by( 'email', $email );
		$data = array();
		if ( $user ) {
			$titles = array();
			foreach ( self::user_ids( (int) $user->ID ) as $id ) {
				$titles[] = get_the_title( $id );
			}
			if ( $titles ) {
				$data[] = array(
					'group_id'    => 'storekit-wishlist',
					'group_label' => __( 'Wishlist', 'store-kit' ),
					'item_id'     => 'storekit-wishlist-' . $user->ID,
					'data'        => array(
						array(
							'name'  => __( 'Products', 'store-kit' ),
							'value' => implode( ', ', $titles ),
						),
					),
				);
			}
		}
		return array(
			'data' => $data,
			'done' => true,
		);
	}

	/**
	 * Personal data eraser callback.
	 *
	 * @param string $email Customer email address.
	 * @return array{items_removed: bool, items_retained: bool, messages: string[], done: bool}
	 */
	public static function erase_data( string $email ): array {
		$user    = get_user_by( 'email', $email );
		$removed = false;
		if ( $user && self::user_ids( (int) $user->ID ) ) {
			delete_user_meta( $user->ID, self::META_KEY );
			$removed = true;
		}
		return array(
			'items_removed'  => $removed,
			'items_retained' => false,
			'messages'       => array(),
			'done'           => true,
		);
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
		static $configured = false;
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
			plugins_url( 'assets/js/wishlist.js', dirname( __DIR__ ) . '/store-kit.php' ),
			array( 'storekit-store' ),
			VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
		if ( $configured ) {
			return;
		}
		$configured = true;
		$config     = array( 'loggedIn' => is_user_logged_in() );
		if ( $config['loggedIn'] ) {
			$config['ids']     = self::user_ids( get_current_user_id() );
			$config['ajaxUrl'] = admin_url( 'admin-ajax.php' );
			$config['action']  = self::AJAX_ACTION;
			$config['nonce']   = wp_create_nonce( self::NONCE );
		}
		wp_add_inline_script( self::HANDLE, 'window.storekitWishlist = ' . wp_json_encode( $config ) . ';', 'before' );
	}

	/**
	 * Prints the heart button for the current product (classic themes, through WooCommerce hooks).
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
	 * Returns the heart button markup for a product; empty when the theme has not opted in.
	 *
	 * @param \WC_Product $product Product.
	 * @return string
	 */
	public static function button( \WC_Product $product ): string {
		if ( ! current_theme_supports( self::THEME_SUPPORT ) ) {
			return '';
		}
		self::enqueue();
		$name = $product->get_name();
		ob_start();
		?>
		<button type="button" class="storekit-wishlist-button" data-storekit-wishlist="<?php echo esc_attr( (string) $product->get_id() ); ?>" aria-pressed="false" aria-label="<?php /* translators: %s: product name. */ echo esc_attr( sprintf( __( 'Wishlist: %s', 'store-kit' ), $name ) ); ?>">
			<svg class="storekit-wishlist-button__icon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M12 21s-7.5-4.6-9.4-9.2C1.2 8.3 3.2 5 6.6 5c2 0 3.5 1.1 5.4 3.2C13.9 6.1 15.4 5 17.4 5c3.4 0 5.4 3.3 4 6.8C19.5 16.4 12 21 12 21z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
			<span class="storekit-wishlist-button__text"><?php esc_html_e( 'Wishlist', 'store-kit' ); ?></span>
		</button>
		<?php
		return (string) ob_get_clean();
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
			if ( ! self::is_listable( $id ) || ! $product instanceof \WC_Product ) {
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
