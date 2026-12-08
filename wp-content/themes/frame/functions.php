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
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_editor_style( 'assets/css/main.css' );
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\setup' );

/**
 * Enqueues the theme stylesheet. The version is the file mtime so caches refresh on change.
 */
function enqueue_assets(): void {
	$path = get_template_directory() . '/assets/css/main.css';
	wp_enqueue_style(
		'frame-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array(),
		(string) filemtime( $path )
	);

	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		$account = get_template_directory() . '/assets/css/account.css';
		wp_enqueue_style(
			'frame-account',
			get_template_directory_uri() . '/assets/css/account.css',
			array( 'frame-main' ),
			(string) filemtime( $account )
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
	$scripts->add_data( 'jquery', 'strategy', 'defer' );
}
add_action( 'wp_default_scripts', __NAMESPACE__ . '\lighten_jquery' );
