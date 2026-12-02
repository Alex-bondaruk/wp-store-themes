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

	register_nav_menus(
		array(
			'primary' => __( 'Main menu', 'pure' ),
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
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_assets' );

require_once __DIR__ . '/inc/woocommerce.php';
