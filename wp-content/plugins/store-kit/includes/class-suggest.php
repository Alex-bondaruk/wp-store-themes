<?php
/**
 * Search suggestions: a search form that shows matching products while the visitor types.
 *
 * @package StoreKit
 */

namespace StoreKit;

defined( 'ABSPATH' ) || exit;

/**
 * Renders the search form (an ARIA combobox with a plain GET form as fallback) and serves the suggestions (spec 0015).
 */
class Suggest {

	public const HANDLE        = 'storekit-suggest';
	public const THEME_SUPPORT = 'storekit-search';
	public const REST_NS       = 'store-kit/v1';
	public const REST_PATH     = '/search-suggestions';
	public const LIMIT         = 6;
	public const MAX_QUERY     = 60;
	public const CACHE_SECONDS = 60;

	/**
	 * Registers the shortcode and the REST route.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_shortcode( 'storekit_search', array( self::class, 'render_shortcode' ) );
		add_action( 'rest_api_init', array( self::class, 'register_route' ) );
	}

	/**
	 * Cleans the typed text: tags and extra spaces removed, at most MAX_QUERY characters.
	 *
	 * @param mixed $raw Raw value, normally the `q` argument.
	 * @return string
	 */
	public static function clean_query( $raw ): string {
		if ( ! is_string( $raw ) ) {
			return '';
		}
		$text = trim( preg_replace( '/\s+/', ' ', sanitize_text_field( $raw ) ) ?? '' );
		return function_exists( 'mb_substr' ) ? mb_substr( $text, 0, self::MAX_QUERY ) : substr( $text, 0, self::MAX_QUERY );
	}

	/**
	 * The shortcode `[storekit_search]` prints a form with the default classes.
	 *
	 * @return string
	 */
	public static function render_shortcode(): string {
		return self::form();
	}

	/**
	 * The search form. A theme passes its own classes so the form looks like its other fields.
	 *
	 * @param array<string, string> $args Optional: id, form_class, field_class, submit_class, placeholder.
	 * @return string Empty when the theme has not opted in.
	 */
	public static function form( array $args = array() ): string {
		if ( ! current_theme_supports( self::THEME_SUPPORT ) ) {
			return '';
		}
		$args = wp_parse_args(
			$args,
			array(
				'id'           => 'storekit-search-field',
				'form_class'   => 'storekit-suggest',
				'field_class'  => 'storekit-suggest__field',
				'submit_class' => 'storekit-suggest__submit',
				'placeholder'  => __( 'Search products', 'store-kit' ),
			)
		);
		wp_enqueue_script(
			self::HANDLE,
			plugins_url( 'assets/js/suggest.js', dirname( __DIR__ ) . '/store-kit.php' ),
			array(),
			VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
		$id = (string) $args['id'];
		ob_start();
		?>
		<form role="search" method="get" class="<?php echo esc_attr( $args['form_class'] ); ?> storekit-suggest" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-storekit-suggest
			data-endpoint="<?php echo esc_url( rest_url( self::REST_NS . self::REST_PATH ) ); ?>"
			data-all-text="<?php esc_attr_e( 'See all results', 'store-kit' ); ?>"
			data-count-text="<?php /* translators: %s: number of products. */ esc_attr_e( 'Products found: %s', 'store-kit' ); ?>"
			data-none-text="<?php esc_attr_e( 'No products found.', 'store-kit' ); ?>">
			<label class="screen-reader-text" for="<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Search', 'store-kit' ); ?></label>
			<input type="search" id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $args['field_class'] ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr( $args['placeholder'] ); ?>"
				role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="<?php echo esc_attr( $id ); ?>-list" autocomplete="off">
			<input type="hidden" name="post_type" value="product">
			<button type="submit" class="<?php echo esc_attr( $args['submit_class'] ); ?>"><?php esc_html_e( 'Search', 'store-kit' ); ?></button>
			<div class="storekit-suggest__panel" data-storekit-suggest-panel hidden>
				<p class="storekit-suggest__none" data-storekit-suggest-none hidden></p>
				<ul class="storekit-suggest__list" id="<?php echo esc_attr( $id ); ?>-list" role="listbox" aria-label="<?php esc_attr_e( 'Search suggestions', 'store-kit' ); ?>"></ul>
			</div>
			<span class="screen-reader-text" role="status" aria-live="polite" data-storekit-suggest-status></span>
		</form>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * Registers the public, read-only route.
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
					'q' => array(
						'type'     => 'string',
						'required' => true,
					),
				),
			)
		);
	}

	/**
	 * Returns up to LIMIT published, visible products that match the query. Catalog data only.
	 *
	 * @param \WP_REST_Request $request Request with the `q` argument.
	 * @return \WP_REST_Response
	 */
	public static function rest_items( \WP_REST_Request $request ): \WP_REST_Response {
		$query = self::clean_query( $request->get_param( 'q' ) );
		if ( mb_strlen( $query ) < 2 ) {
			return new \WP_REST_Response( array( 'items' => array() ) );
		}
		// A minute of caching keeps repeated or automated requests off the database.
		$key    = 'storekit_suggest_' . md5( $query . '|' . get_locale() );
		$cached = get_transient( $key );
		if ( is_array( $cached ) ) {
			return new \WP_REST_Response( array( 'items' => $cached ) );
		}
		$found = new \WP_Query(
			array(
				'post_type'           => 'product',
				'post_status'         => 'publish',
				's'                   => $query,
				'posts_per_page'      => self::LIMIT,
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
			)
		);
		$items = array();
		foreach ( $found->posts as $post ) {
			$product = wc_get_product( $post->ID );
			if ( ! $product instanceof \WC_Product || ! $product->is_visible() ) {
				continue;
			}
			$items[] = array(
				'id'         => $product->get_id(),
				'title'      => $product->get_name(),
				'url'        => get_permalink( $product->get_id() ),
				'image'      => $product->get_image( 'woocommerce_gallery_thumbnail', array( 'alt' => '' ) ),
				'price_html' => $product->get_price_html(),
			);
		}
		set_transient( $key, $items, self::CACHE_SECONDS );
		return new \WP_REST_Response( array( 'items' => $items ) );
	}
}
