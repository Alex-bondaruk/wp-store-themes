<?php
/**
 * Theme functions bootstrap.
 *
 * @package Pure
 */

namespace Pure\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Registers theme supports.
 */
function setup(): void {
	load_theme_textdomain( 'pure', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary'        => __( 'Main menu', 'pure' ),
			'footer-shop'    => __( 'Footer: shop', 'pure' ),
			'footer-company' => __( 'Footer: company', 'pure' ),
			'footer-help'    => __( 'Footer: help', 'pure' ),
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
		'pure-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array(),
		(string) filemtime( $path )
	);

	if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		$shop = get_template_directory() . '/assets/css/shop.css';
		wp_enqueue_style(
			'pure-shop',
			get_template_directory_uri() . '/assets/css/shop.css',
			array( 'pure-main' ),
			(string) filemtime( $shop )
		);
	}

	if ( function_exists( 'is_product' ) && is_product() ) {
		$product_css = get_template_directory() . '/assets/css/product.css';
		wp_enqueue_style(
			'pure-product',
			get_template_directory_uri() . '/assets/css/product.css',
			array( 'pure-shop' ),
			(string) filemtime( $product_css )
		);
	}

	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		$checkout_css = get_template_directory() . '/assets/css/checkout.css';
		wp_enqueue_style(
			'pure-checkout',
			get_template_directory_uri() . '/assets/css/checkout.css',
			array( 'pure-shop' ),
			(string) filemtime( $checkout_css )
		);
	}

	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		$account_css = get_template_directory() . '/assets/css/account.css';
		wp_enqueue_style(
			'pure-account',
			get_template_directory_uri() . '/assets/css/account.css',
			array( 'pure-checkout' ),
			(string) filemtime( $account_css )
		);
	}

	$script = get_template_directory() . '/assets/js/navigation.js';
	wp_enqueue_script(
		'pure-navigation',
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
 * Registers the pattern category used by the theme's patterns.
 */
function register_pattern_categories(): void {
	register_block_pattern_category(
		'pure-home',
		array( 'label' => __( 'Pure: home page', 'pure' ) )
	);
	register_block_pattern_category(
		'pure-company',
		array( 'label' => __( 'Pure: company pages', 'pure' ) )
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
		'<svg class="pure-icon" aria-hidden="true" focusable="false"><use href="#pure-icon-%s"></use></svg>',
		esc_attr( $name )
	);
}

/**
 * Prints the three footer menu columns.
 */
function footer_menus(): void {
	$columns = array(
		'footer-shop'    => __( 'Shop', 'pure' ),
		'footer-company' => __( 'Company', 'pure' ),
		'footer-help'    => __( 'Help', 'pure' ),
	);

	foreach ( $columns as $location => $heading ) {
		echo '<nav aria-label="' . esc_attr( $heading ) . '">';
		echo '<p class="pure-footer__title">' . esc_html( $heading ) . '</p>';
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => '',
				'menu_class'     => 'pure-footer__menu',
				'fallback_cb'    => false,
				'depth'          => 1,
			)
		);
		echo '</nav>';
	}
}

require_once __DIR__ . '/inc/woocommerce.php';
