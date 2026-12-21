<?php
/**
 * Theme functions bootstrap.
 *
 * {{generated}}
 *
 * @package {{P}}
 */

namespace {{P}}\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Registers theme supports.
 */
function setup(): void {
	load_theme_textdomain( '{{p}}', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	add_theme_support(
		'custom-logo',
		array(
			'height'               => 88,
			'width'                => 320,
			'flex-height'          => true,
			'flex-width'           => true,
			'unlink-homepage-logo' => false,
		)
	);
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
	add_theme_support( 'html5', array( 'search-form', 'comment-list', 'comment-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary'        => __( 'Main menu', '{{p}}' ),
			'footer-shop'    => __( 'Footer: shop', '{{p}}' ),
			'footer-company' => __( 'Footer: company', '{{p}}' ),
			'footer-help'    => __( 'Footer: help', '{{p}}' ),
		)
	);
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\setup' );

/**
 * Keeps the header logo eager: it is above the fold, so lazy loading would delay the largest paint.
 *
 * @param array $attr Image attributes.
 * @return array
 */
function logo_attributes( array $attr ): array {
	$attr['loading']       = 'eager';
	$attr['fetchpriority'] = 'high';
	return $attr;
}
add_filter( 'get_custom_logo_image_attributes', __NAMESPACE__ . '\logo_attributes' );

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
 * Whether the page needs the shop stylesheet (WooCommerce pages, and any page a theme adds).
 */
function needs_shop_styles(): bool {
	if ( ! function_exists( 'is_woocommerce' ) ) {
		return false;
	}

	/* {{slot:shop-styles-pages}} */

	return is_woocommerce() || is_cart() || is_checkout() || is_account_page();
}

/**
 * Enqueues theme assets. Versions come from asset_version().
 */
function enqueue_assets(): void {
	$path = get_template_directory() . '/assets/css/main.css';
	wp_enqueue_style(
		'{{p}}-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array(),
		asset_version( $path )
	);

	if ( needs_shop_styles() ) {
		$shop = get_template_directory() . '/assets/css/shop.css';
		wp_enqueue_style(
			'{{p}}-shop',
			get_template_directory_uri() . '/assets/css/shop.css',
			array( '{{p}}-main' ),
			asset_version( $shop )
		);
	}

	if ( function_exists( 'is_product' ) && is_product() ) {
		$product_css = get_template_directory() . '/assets/css/product.css';
		wp_enqueue_style(
			'{{p}}-product',
			get_template_directory_uri() . '/assets/css/product.css',
			array( '{{p}}-shop' ),
			asset_version( $product_css )
		);
	}

	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		$checkout_css = get_template_directory() . '/assets/css/checkout.css';
		wp_enqueue_style(
			'{{p}}-checkout',
			get_template_directory_uri() . '/assets/css/checkout.css',
			array( '{{p}}-shop' ),
			asset_version( $checkout_css )
		);
	}

	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		$account_css = get_template_directory() . '/assets/css/account.css';
		wp_enqueue_style(
			'{{p}}-account',
			get_template_directory_uri() . '/assets/css/account.css',
			array( '{{p}}-checkout' ),
			asset_version( $account_css )
		);
	}

	$script = get_template_directory() . '/assets/js/navigation.js';
	wp_enqueue_script(
		'{{p}}-navigation',
		get_template_directory_uri() . '/assets/js/navigation.js',
		array(),
		asset_version( $script ),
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
		'{{p}}-home',
		array( 'label' => __( '{{P}}: home page', '{{p}}' ) )
	);
	register_block_pattern_category(
		'{{p}}-company',
		array( 'label' => __( '{{P}}: company pages', '{{p}}' ) )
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
		'<svg class="{{p}}-icon" aria-hidden="true" focusable="false"><use href="#{{p}}-icon-%s"></use></svg>',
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

	echo '<ul class="{{p}}-footer__menu {{p}}-footer__contacts">';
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
		echo '<li><a href="' . esc_url( $instagram ) . '" rel="noopener">' . esc_html__( 'Instagram', '{{p}}' ) . '</a></li>';
	}
	if ( '' !== $facebook ) {
		echo '<li><a href="' . esc_url( $facebook ) . '" rel="noopener">' . esc_html__( 'Facebook', '{{p}}' ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Prints the three footer menu columns.
 */
function footer_menus(): void {
	$columns = array(
		'footer-shop'    => __( 'Shop', '{{p}}' ),
		'footer-company' => __( 'Company', '{{p}}' ),
		'footer-help'    => __( 'Help', '{{p}}' ),
	);

	foreach ( $columns as $location => $heading ) {
		echo '<nav aria-label="' . esc_attr( $heading ) . '">';
		echo '<p class="{{p}}-footer__title">' . esc_html( $heading ) . '</p>';
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => '',
				'menu_class'     => '{{p}}-footer__menu',
				'fallback_cb'    => false,
				'depth'          => 1,
			)
		);
		echo '</nav>';
	}
}

require_once __DIR__ . '/inc/woocommerce.php';
