<?php
/**
 * WooCommerce integration: page wrappers and the header cart counter.
 *
 * @package Folio
 */

namespace Folio\Theme;

defined( 'ABSPATH' ) || exit;

// Replace the default WooCommerce wrappers with our own.
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

// The theme has no sidebar; filters and navigation live in the page content.
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/**
 * Drops WooCommerce's float layout stylesheets; the theme has its own grid (assets/css/shop.css).
 *
 * @param array<string, array<string, mixed>> $styles WooCommerce front-end styles.
 * @return array<string, array<string, mixed>>
 */
function woocommerce_styles( array $styles ): array {
	unset( $styles['woocommerce-layout'], $styles['woocommerce-smallscreen'] );

	return $styles;
}
add_filter( 'woocommerce_enqueue_styles', __NAMESPACE__ . '\woocommerce_styles' );

/**
 * Products per page and columns in the catalog grid.
 */
add_filter(
	'loop_shop_per_page',
	static function (): int {
		return 12;
	}
);
add_filter(
	'loop_shop_columns',
	static function (): int {
		return 4;
	}
);

/**
 * Opens the shop page container.
 */
function shop_wrapper_start(): void {
	echo '<div class="folio-container folio-shop"><main class="folio-shop__main">';
}
add_action( 'woocommerce_before_main_content', __NAMESPACE__ . '\shop_wrapper_start', 10 );

/**
 * Closes the shop page container.
 */
function shop_wrapper_end(): void {
	echo '</main></div>';
}
add_action( 'woocommerce_after_main_content', __NAMESPACE__ . '\shop_wrapper_end', 10 );

/**
 * Number of items in the cart (0 when WooCommerce or the cart is not available).
 */
function cart_count(): int {
	return function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
}

/**
 * Refreshes the header cart counter after adding a product (AJAX fragment).
 *
 * @param array<string, string> $fragments WooCommerce fragments.
 * @return array<string, string>
 */
function cart_count_fragment( array $fragments ): array {
	$count = cart_count();

	$fragments['span.folio-cart__count'] = '<span class="folio-cart__count" data-count="' . esc_attr( (string) $count ) . '">' . esc_html( (string) $count ) . '</span>';

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', __NAMESPACE__ . '\cart_count_fragment' );

/**
 * Prints WooCommerce front-end scripts in the footer; WooCommerce puts several in the head, which blocks rendering.
 */
function woocommerce_scripts_to_footer(): void {
	if ( ! function_exists( 'WC' ) ) {
		return;
	}
	$scripts = wp_scripts();
	$base    = WC()->plugin_url();
	foreach ( $scripts->registered as $handle => $script ) {
		if ( is_string( $script->src ) && 0 === strpos( $script->src, $base ) ) {
			wp_script_add_data( $handle, 'group', 1 );
		}
	}
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\woocommerce_scripts_to_footer', 100 );

/**
 * Uses the theme's warm placeholder instead of WooCommerce's grey one.
 *
 * @return string Placeholder image URL.
 */
function placeholder_image(): string {
	return get_theme_file_uri( 'assets/images/placeholder.svg' );
}
add_filter( 'woocommerce_placeholder_img_src', __NAMESPACE__ . '\\placeholder_image' );
