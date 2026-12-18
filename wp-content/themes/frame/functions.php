<?php
/**
 * Theme functions bootstrap.
 *
 * @package Frame
 */

namespace Frame\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Registers theme supports.
 */
function setup(): void {
	load_theme_textdomain( 'frame', get_template_directory() . '/languages' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'storekit-wishlist' );
	add_theme_support( 'storekit-compare' );
	add_theme_support( 'storekit-filters' );
	add_theme_support( 'storekit-recent' );
	add_theme_support( 'storekit-search' );
	add_theme_support( 'storekit-sticky-cart' );
	add_theme_support( 'storekit-stock' );
	add_theme_support( 'storekit-sale-percent' );
	add_theme_support( 'storekit-shipping-progress' );
	add_theme_support( 'storekit-quantity' );
	add_theme_support( 'storekit-add-confirmation' );
	add_theme_support( 'storekit-empty-cart' );
	add_theme_support( 'storekit-back-to-top' );
	add_theme_support( 'storekit-image-lightbox' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_editor_style( 'assets/css/main.css' );
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\setup' );

/**
 * Address of the shop page. The patterns link here instead of a fixed /shop/, which stops working as soon as the
 * owner changes the page's address (or WooCommerce is not active yet).
 *
 * @return string
 */
function shop_url(): string {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
}

/**
 * Returns the cache-busting version of a theme asset.
 *
 * With WP_DEBUG on (the local stack) it is the file mtime, so edits show at
 * once. Elsewhere it is the theme version: identical on every node of a
 * cluster, so a deploy does not give each node its own asset URL and CDN entry.
 * Bump the version in style.css when a release changes an asset.
 *
 * @param string $path Absolute path of the asset file.
 */
function asset_version( string $path ): string {
	if ( defined( 'WP_DEBUG' ) && WP_DEBUG && is_file( $path ) ) {
		return (string) filemtime( $path );
	}

	return (string) wp_get_theme()->get( 'Version' );
}

/**
 * Enqueues the theme stylesheet. Versions come from asset_version().
 */
function enqueue_assets(): void {
	$path = get_template_directory() . '/assets/css/main.css';
	wp_enqueue_style(
		'frame-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array(),
		asset_version( $path )
	);

	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		$account = get_template_directory() . '/assets/css/account.css';
		wp_enqueue_style(
			'frame-account',
			get_template_directory_uri() . '/assets/css/account.css',
			array( 'frame-main' ),
			asset_version( $account )
		);
	}
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_assets' );

/**
 * Registers the pattern category used by the theme's patterns.
 */
function register_pattern_categories(): void {
	register_block_pattern_category(
		'frame-home',
		array( 'label' => __( 'Frame: home page', 'frame' ) )
	);
	register_block_pattern_category(
		'frame-company',
		array( 'label' => __( 'Frame: company pages', 'frame' ) )
	);
}
add_action( 'init', __NAMESPACE__ . '\register_pattern_categories' );

/**
 * Drops the mini-cart drawer markup. The header cart links to the cart page, so the drawer never opens, but
 * WooCommerce still prints it in the footer with aria-hidden and focusable content, which axe reports.
 *
 * @param string $content Block HTML.
 * @return string
 */
function drop_mini_cart_drawer( string $content ): string {
	global $wp_filter;

	if ( empty( $wp_filter['wp_footer'] ) ) {
		return $content;
	}
	foreach ( $wp_filter['wp_footer']->callbacks as $priority => $callbacks ) {
		foreach ( $callbacks as $callback ) {
			$function = $callback['function'];
			if ( is_array( $function ) && isset( $function[1] ) && 'render_mini_cart_overlay' === $function[1] ) {
				remove_action( 'wp_footer', $function, $priority );
			}
		}
	}
	return $content;
}
add_filter( 'render_block_woocommerce/mini-cart', __NAMESPACE__ . '\drop_mini_cart_drawer' );

/**
 * Starts the aria-label of a product button with its visible text (WCAG "label in name").
 * WooCommerce labels the button "Read more about <product>" while the visible text differs after translation.
 *
 * @param string $content Block HTML.
 * @return string
 */
function product_button_label_in_name( string $content ): string {
	if ( ! preg_match( '/aria-label="([^"]*)"/', $content, $label ) ) {
		return $content;
	}
	$text = trim( wp_strip_all_tags( $content ) );
	if ( '' === $text || false !== stripos( $label[1], $text ) ) {
		return $content;
	}
	return str_replace( $label[0], 'aria-label="' . esc_attr( $text . ': ' . html_entity_decode( $label[1] ) ) . '"', $content );
}
add_filter( 'render_block_woocommerce/product-button', __NAMESPACE__ . '\product_button_label_in_name' );

/**
 * Keeps jQuery off the critical path: no migrate shim, and jQuery is deferred.
 *
 * WooCommerce still needs jQuery, but it must not block rendering of every page (S0001-AC7).
 *
 * @param \WP_Scripts $scripts Script registry.
 */
function lighten_jquery( \WP_Scripts $scripts ): void {
	if ( is_admin() || ! isset( $scripts->registered['jquery'] ) ) {
		return;
	}
	$scripts->registered['jquery']->deps = array( 'jquery-core' );
	$scripts->add_data( 'jquery', 'group', 1 );
	$scripts->add_data( 'jquery-core', 'group', 1 );
	// WooCommerce block scripts are deferred in the head and pull jQuery in with them, so jQuery is deferred too.
	$scripts->add_data( 'jquery-core', 'strategy', 'defer' );
}
add_action( 'wp_default_scripts', __NAMESPACE__ . '\lighten_jquery' );

/**
 * Drops the classic WooCommerce stylesheets: the block templates style the shop themselves.
 *
 * Those files are render-blocking and cost Lighthouse performance on every shop page.
 *
 * @param array<string, mixed> $styles Registered WooCommerce stylesheets.
 * @return array<string, mixed>
 */
function drop_classic_woocommerce_styles( array $styles ): array {
	unset( $styles['woocommerce-layout'], $styles['woocommerce-smallscreen'], $styles['woocommerce-general'] );
	return $styles;
}
add_filter( 'woocommerce_enqueue_styles', __NAMESPACE__ . '\drop_classic_woocommerce_styles' );

/**
 * Turns the product gallery into plain markup: no slider, zoom or lightbox.
 *
 * Their scripts swap the first image after load, which delays the largest paint of the product page.
 */
function plain_product_gallery(): void {
	wp_dequeue_style( 'photoswipe' );
	wp_dequeue_style( 'photoswipe-default-skin' );
	// The mini-cart drawer is removed, so its stylesheet is never needed.
	wp_dequeue_style( 'wc-blocks-style-mini-cart-contents' );
}
add_action( 'wp_print_styles', __NAMESPACE__ . '\plain_product_gallery', 100 );
add_filter( 'woocommerce_single_product_zoom_enabled', '__return_false', 99 );
add_filter( 'woocommerce_single_product_flexslider_enabled', '__return_false', 99 );
add_filter( 'woocommerce_single_product_photoswipe_enabled', '__return_false', 99 );

/**
 * Loads the main product image eagerly: it is the largest paint of the product page.
 *
 * WooCommerce marks it lazy with `sizes="auto"`, so the browser fetches it twice.
 * Only the first image changes; thumbnails keep their lazy loading.
 *
 * @param string $html Gallery block markup.
 * @return string
 */
function prioritise_main_product_image( string $html ): string {
	$tags  = new \WP_HTML_Tag_Processor( $html );
	$first = true;
	while ( $tags->next_tag( array( 'tag_name' => 'img' ) ) ) {
		// Thumbnails below the main image stay lazy.
		if ( ! $first ) {
			continue;
		}
		$tags->remove_attribute( 'loading' );
		$tags->remove_attribute( 'sizes' );
		$tags->set_attribute( 'fetchpriority', 'high' );
		$first = false;
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_woocommerce/product-image-gallery', __NAMESPACE__ . '\prioritise_main_product_image' );

/**
 * Prints small theme and WooCommerce stylesheets inline instead of as render-blocking links.
 *
 * A block-theme page pulls a dozen tiny block stylesheets; one request each is the main cost of
 * the first paint. Relative `url()` references are rewritten to absolute ones.
 *
 * @param string $tag    Link tag.
 * @param string $handle Style handle.
 * @param string $href   Stylesheet URL.
 * @return string
 */
function inline_small_stylesheets( string $tag, string $handle, string $href ): string {
	if ( is_admin() ) {
		return $tag;
	}
	$base = array(
		content_url( 'plugins/woocommerce/' ) => WP_CONTENT_DIR . '/plugins/woocommerce/',
		includes_url( 'blocks/' )             => ABSPATH . 'wp-includes/blocks/',
		get_template_directory_uri() . '/'    => get_template_directory() . '/',
	);
	foreach ( $base as $url => $dir ) {
		if ( 0 !== strpos( $href, $url ) ) {
			continue;
		}
		$path = $dir . strtok( substr( $href, strlen( $url ) ), '?' );
		if ( ! is_readable( $path ) || filesize( $path ) > 60000 ) {
			return $tag;
		}
		$css = file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		if ( false === $css ) {
			return $tag;
		}
		$css = preg_replace( '/url\(\s*([\'"]?)(?!data:|https?:|\/|#)/', 'url($1' . dirname( $href ) . '/', $css );
		return '<style id="' . esc_attr( $handle ) . '-inline-css">' . $css . "</style>\n";
	}
	return $tag;
}
add_filter( 'style_loader_tag', __NAMESPACE__ . '\inline_small_stylesheets', 10, 3 );

/**
 * Adds the wishlist counter in front of the mini cart in the header.
 *
 * @param string $content Mini cart block HTML.
 * @return string
 */
function add_wishlist_counter( string $content ): string {
	if ( ! class_exists( '\StoreKit\Wishlist' ) ) {
		return $content;
	}
	return \StoreKit\Wishlist::counter( 'frame-wishlist' ) . $content;
}
add_filter( 'render_block_woocommerce/mini-cart', __NAMESPACE__ . '\add_wishlist_counter', 20 );

/**
 * Adds the wishlist button after the product button and after the add-to-cart form.
 *
 * @param string    $content  Block HTML.
 * @param array     $block    Parsed block.
 * @param \WP_Block $instance Block instance, which knows the product of the loop.
 * @return string
 */
function add_wishlist_button( string $content, array $block, \WP_Block $instance ): string {
	if ( ! class_exists( '\StoreKit\Wishlist' ) ) {
		return $content;
	}
	$post_id = (int) ( $instance->context['postId'] ?? get_the_ID() );
	$product = $post_id ? wc_get_product( $post_id ) : false;
	return $product instanceof \WC_Product ? $content . \StoreKit\Wishlist::button( $product ) : $content;
}
add_filter( 'render_block_woocommerce/product-button', __NAMESPACE__ . '\add_wishlist_button', 20, 3 );
add_filter( 'render_block_woocommerce/add-to-cart-form', __NAMESPACE__ . '\add_wishlist_button', 20, 3 );

/**
 * The block product template also fires the classic hooks the plugin uses, so a card would get each control
 * twice. Frame places the card controls through the block filters instead; the add-to-cart form block covers the product page.
 *
 * @return void
 */
function drop_classic_control_hooks(): void {
	remove_action( 'woocommerce_after_shop_loop_item', array( 'StoreKit\\Wishlist', 'render_button' ), 15 );
	remove_action( 'woocommerce_after_shop_loop_item', array( 'StoreKit\\Compare', 'render_button' ), 16 );
	remove_action( 'woocommerce_single_product_summary', array( 'StoreKit\\Wishlist', 'render_button' ), 35 );
	remove_action( 'woocommerce_single_product_summary', array( 'StoreKit\\Compare', 'render_button' ), 36 );
	// The recently viewed row is placed by the single product template.
	remove_action( 'woocommerce_after_single_product_summary', array( 'StoreKit\\Recent', 'print_section' ), 25 );
	// The stock notice is placed by the single product template.
	remove_action( 'woocommerce_single_product_summary', array( 'StoreKit\\Stock', 'print_notice' ), 11 );
	// The sticky bar is placed by the single product template.
	remove_action( 'woocommerce_after_single_product', array( 'StoreKit\\StickyCart', 'print_bar' ) );
	// The filter panel and its empty message are placed by the archive template and a block filter.
	remove_action( 'woocommerce_before_shop_loop', array( 'StoreKit\\Filters', 'print_form' ), 5 );
	remove_action( 'woocommerce_no_products_found', array( 'StoreKit\\Filters', 'print_no_results' ), 20 );
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\drop_classic_control_hooks', 20 );

/**
 * Adds the compare control after the wishlist button, on the same two blocks (spec 0012).
 *
 * @param string    $content  Block HTML.
 * @param array     $block    Parsed block.
 * @param \WP_Block $instance Block instance, which knows the product of the loop.
 * @return string
 */
function add_compare_button( string $content, array $block, \WP_Block $instance ): string {
	if ( ! class_exists( '\StoreKit\Compare' ) ) {
		return $content;
	}
	static $done = array();
	$post_id     = (int) ( $instance->context['postId'] ?? get_the_ID() );
	$product     = $post_id ? wc_get_product( $post_id ) : false;
	// Both blocks can render for one product (a card has a button and a form); one control is enough.
	if ( ! $product instanceof \WC_Product || isset( $done[ $post_id ] ) ) {
		return $content;
	}
	$done[ $post_id ] = true;
	return $content . \StoreKit\Compare::button( $product );
}
add_filter( 'render_block_woocommerce/product-button', __NAMESPACE__ . '\add_compare_button', 21, 3 );
add_filter( 'render_block_woocommerce/add-to-cart-form', __NAMESPACE__ . '\add_compare_button', 21, 3 );

/**
 * Adds the filters' "nothing matches" message to the product collection's empty state (spec 0013).
 *
 * @param string $content Block HTML.
 * @return string
 */
function add_filters_no_results( string $content ): string {
	return class_exists( '\StoreKit\Filters' ) ? $content . \StoreKit\Filters::no_results() : $content;
}
add_filter( 'render_block_woocommerce/product-collection-no-results', __NAMESPACE__ . '\add_filters_no_results' );

/**
 * Fills the empty search row of the header pattern with the suggestion form (spec 0015). Template parts do not run
 * shortcodes, so a block filter places the form instead.
 *
 * @param string $content Block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function fill_header_search( string $content, array $block ): string {
	if ( 'frame-header__search' !== ( $block['attrs']['className'] ?? '' ) || ! class_exists( '\StoreKit\Suggest' ) ) {
		return $content;
	}
	$form = \StoreKit\Suggest::form();
	return '' === $form ? $content : (string) preg_replace( '#</div>\s*$#', $form . '</div>', $content );
}
add_filter( 'render_block_core/group', __NAMESPACE__ . '\fill_header_search', 10, 2 );
