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
}
add_action( 'init', __NAMESPACE__ . '\register_pattern_categories' );
