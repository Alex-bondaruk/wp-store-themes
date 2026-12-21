<?php
/**
 * WooCommerce integration: page wrappers and the header cart counter.
 *
 * {{generated}}
 *
 * @package {{P}}
 */

namespace {{P}}\Theme;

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
	echo '<div class="{{p}}-container {{p}}-shop"><main class="{{p}}-shop__main">';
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
 * Prints a row of product category pills (header and catalog); the current category is marked.
 */
function category_pills(): void {
	if ( ! function_exists( 'wc_get_page_permalink' ) ) {
		return;
	}

	// Top-level categories only, the busiest ones, so a catalog with hundreds of categories keeps a one-row strip.
	// The list is then put in name order. Use the filter to show more or fewer.
	$limit = max( 1, (int) apply_filters( '{{p}}_category_pills_limit', 12 ) );
	$terms = get_terms(
		array(
			'taxonomy'               => 'product_cat',
			'hide_empty'             => true,
			'parent'                 => 0,
			'exclude'                => array( (int) get_option( 'default_product_cat' ) ),
			'orderby'                => 'count',
			'order'                  => 'DESC',
			'number'                 => $limit,
			'update_term_meta_cache' => false,
		)
	);
	if ( ! is_array( $terms ) || array() === $terms ) {
		return;
	}
	$terms = wp_list_sort( $terms, 'name' );

	$current = is_product_category() ? get_queried_object_id() : 0;

	echo '<nav class="{{p}}-pills" aria-label="' . esc_attr__( 'Categories', '{{p}}' ) . '"><div class="{{p}}-container"><ul class="{{p}}-pills__list">';
	echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '"' . ( is_shop() ? ' aria-current="page"' : '' ) . '>' . esc_html__( 'All products', '{{p}}' ) . '</a></li>';
	foreach ( $terms as $term ) {
		$link = get_term_link( $term );
		if ( is_wp_error( $link ) ) {
			continue;
		}
		echo '<li><a href="' . esc_url( $link ) . '"' . ( $current === $term->term_id ? ' aria-current="page"' : '' ) . '>' . esc_html( $term->name ) . '</a></li>';
	}
	echo '</ul></div></nav>';
}

/**
 * Prints the stock note under the price on catalog cards.
 */
function stock_note(): void {
	global $product;
	if ( ! $product instanceof \WC_Product ) {
		return;
	}

	if ( $product->is_in_stock() ) {
		echo '<p class="{{p}}-stock">' . esc_html__( 'In stock', '{{p}}' ) . '</p>';
		return;
	}
	echo '<p class="{{p}}-stock {{p}}-stock--out">' . esc_html__( 'Out of stock', '{{p}}' ) . '</p>';
}
add_action( 'woocommerce_after_shop_loop_item_title', __NAMESPACE__ . '\\stock_note', 20 );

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

	$fragments['span.{{p}}-cart__count'] = '<span class="{{p}}-cart__count" data-count="' . esc_attr( (string) $count ) . '">' . esc_html( (string) $count ) . '</span>';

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
