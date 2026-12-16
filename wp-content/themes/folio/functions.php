<?php
/**
 * Theme functions bootstrap.
 *
 * @package Folio
 */

namespace Folio\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Registers theme supports.
 */
function setup(): void {
	load_theme_textdomain( 'folio', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-list', 'comment-form', 'gallery', 'caption', 'style', 'script' ) );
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
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary'        => __( 'Main menu', 'folio' ),
			'footer-shop'    => __( 'Footer: shop', 'folio' ),
			'footer-company' => __( 'Footer: company', 'folio' ),
			'footer-help'    => __( 'Footer: help', 'folio' ),
		)
	);
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\setup' );

/**
 * Enqueues theme assets. The version is the file mtime so caches refresh on change.
 */
function enqueue_assets(): void {
	$path = get_template_directory() . '/assets/css/main.css';
	wp_enqueue_style(
		'folio-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array(),
		(string) filemtime( $path )
	);

	if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		$shop = get_template_directory() . '/assets/css/shop.css';
		wp_enqueue_style(
			'folio-shop',
			get_template_directory_uri() . '/assets/css/shop.css',
			array( 'folio-main' ),
			(string) filemtime( $shop )
		);
	}

	if ( function_exists( 'is_product' ) && is_product() ) {
		$product_css = get_template_directory() . '/assets/css/product.css';
		wp_enqueue_style(
			'folio-product',
			get_template_directory_uri() . '/assets/css/product.css',
			array( 'folio-shop' ),
			(string) filemtime( $product_css )
		);
	}

	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		$checkout_css = get_template_directory() . '/assets/css/checkout.css';
		wp_enqueue_style(
			'folio-checkout',
			get_template_directory_uri() . '/assets/css/checkout.css',
			array( 'folio-shop' ),
			(string) filemtime( $checkout_css )
		);
	}

	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		$account_css = get_template_directory() . '/assets/css/account.css';
		wp_enqueue_style(
			'folio-account',
			get_template_directory_uri() . '/assets/css/account.css',
			array( 'folio-checkout' ),
			(string) filemtime( $account_css )
		);
	}

	$script = get_template_directory() . '/assets/js/navigation.js';
	wp_enqueue_script(
		'folio-navigation',
		get_template_directory_uri() . '/assets/js/navigation.js',
		array(),
		(string) filemtime( $script ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_assets' );

/**
 * Keeps jQuery off the critical path: no migrate shim, and jQuery loads in the footer.
 *
 * WooCommerce still needs jQuery, but it must not block rendering of every page (S0001-AC7).
 * Inline scripts that use jQuery are printed after it, in the footer.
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
}
add_action( 'wp_default_scripts', __NAMESPACE__ . '\lighten_jquery' );

/**
 * Reads a store setting from the Store Kit plugin, with a default when the plugin is not active.
 *
 * @param string $name     Setting name, e.g. "phone".
 * @param string $fallback Returned when the setting is missing or empty.
 */
function setting( string $name, string $fallback = '' ): string {
	if ( ! class_exists( '\StoreKit\Settings' ) ) {
		return $fallback;
	}

	return \StoreKit\Settings::get( $name, $fallback );
}

/**
 * Registers the pattern category used by the theme's patterns.
 */
function register_pattern_categories(): void {
	register_block_pattern_category(
		'folio-home',
		array( 'label' => __( 'Folio: home page', 'folio' ) )
	);
	register_block_pattern_category(
		'folio-company',
		array( 'label' => __( 'Folio: company pages', 'folio' ) )
	);
}
add_action( 'init', __NAMESPACE__ . '\register_pattern_categories' );

/**
 * Prints the SVG icon sprite once per page (icons are referenced with <use>).
 */
function icon_sprite(): void {
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.
	echo file_get_contents( get_template_directory() . '/assets/icons/sprite.svg' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Trusted theme asset.
}

/**
 * Prints one icon from the sprite.
 *
 * @param string $name Icon name without the prefix, e.g. "bag".
 */
function icon( string $name ): void {
	printf(
		'<svg class="folio-icon" aria-hidden="true" focusable="false"><use href="#folio-icon-%s"></use></svg>',
		esc_attr( $name )
	);
}

/**
 * Prints the contact lines and social links set on the Store settings page.
 */
function footer_contacts(): void {
	$phone     = setting( 'phone' );
	$email     = setting( 'email' );
	$address   = setting( 'address' );
	$instagram = setting( 'instagram' );
	$facebook  = setting( 'facebook' );

	if ( '' === $phone . $email . $address . $instagram . $facebook ) {
		return;
	}

	echo '<ul class="folio-footer__menu folio-footer__contacts">';
	if ( '' !== $phone ) {
		echo '<li><a href="' . esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) ) . '">' . esc_html( $phone ) . '</a></li>';
	}
	if ( '' !== $email ) {
		echo '<li><a href="' . esc_url( 'mailto:' . $email ) . '">' . esc_html( $email ) . '</a></li>';
	}
	if ( '' !== $address ) {
		echo '<li>' . esc_html( $address ) . '</li>';
	}
	if ( '' !== $instagram ) {
		echo '<li><a href="' . esc_url( $instagram ) . '" rel="noopener">' . esc_html__( 'Instagram', 'folio' ) . '</a></li>';
	}
	if ( '' !== $facebook ) {
		echo '<li><a href="' . esc_url( $facebook ) . '" rel="noopener">' . esc_html__( 'Facebook', 'folio' ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Prints the three footer menu columns.
 */
function footer_menus(): void {
	$columns = array(
		'footer-shop'    => __( 'Shop', 'folio' ),
		'footer-company' => __( 'Company', 'folio' ),
		'footer-help'    => __( 'Help', 'folio' ),
	);

	foreach ( $columns as $location => $heading ) {
		echo '<nav aria-label="' . esc_attr( $heading ) . '">';
		echo '<p class="folio-footer__title">' . esc_html( $heading ) . '</p>';
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => '',
				'menu_class'     => 'folio-footer__menu',
				'fallback_cb'    => false,
				'depth'          => 1,
			)
		);
		echo '</nav>';
	}
}

require_once __DIR__ . '/inc/woocommerce.php';
