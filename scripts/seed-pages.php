<?php
// Default pages, menus, blog posts and settings built from the active theme's patterns.
// Run via scripts/seed-pages.sh. Idempotent: pages are keyed by slug, menus are rebuilt, posts by slug.
// Do NOT run on a live site: it overwrites the content of these pages.

$theme    = getenv( 'THEME_SLUG' );
$registry = WP_Block_Patterns_Registry::get_instance();

/**
 * Pattern markup by slug suffix, e.g. "company-about".
 *
 * @param WP_Block_Patterns_Registry $registry Registry.
 * @param string                     $theme    Theme slug (pattern namespace).
 * @param string                     $name     Pattern name without namespace.
 */
function seed_pattern( $registry, $theme, $name ) {
	$pattern = $registry->get_registered( $theme . '/' . $name );
	if ( ! $pattern ) {
		WP_CLI::error( "Pattern $theme/$name is not registered. Is the theme active and WP_DEVELOPMENT_MODE=theme set?" );
	}
	return $pattern['content'];
}

/**
 * Creates or updates a published page by slug and returns its ID.
 */
function seed_page( $slug, $title, $content ) {
	$existing = get_page_by_path( $slug );
	$args     = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_content' => $content,
	);
	if ( $existing ) {
		$args['ID'] = $existing->ID;
		return wp_update_post( $args );
	}
	return wp_insert_post( $args );
}

$pages = array(
	'home'     => array( 'Home', implode( "\n\n", array_map( fn( $n ) => seed_pattern( $registry, $theme, $n ), array( 'home-hero', 'home-picks', 'home-highlights' ) ) ) ),
	'about'    => array( 'About us', seed_pattern( $registry, $theme, 'company-about' ) ),
	'contacts' => array( 'Contacts', seed_pattern( $registry, $theme, 'company-contacts' ) ),
	'delivery' => array( 'Delivery and payment', seed_pattern( $registry, $theme, 'company-delivery' ) ),
	'returns'  => array( 'Returns', seed_pattern( $registry, $theme, 'company-returns' ) ),
	'faq'      => array( 'FAQ', seed_pattern( $registry, $theme, 'company-faq' ) ),
	'privacy'  => array( 'Privacy policy', seed_pattern( $registry, $theme, 'legal-privacy' ) ),
	'terms'    => array( 'Terms and conditions', seed_pattern( $registry, $theme, 'legal-terms' ) ),
	'blog'     => array( 'Blog', '' ),
);

$ids = array();
foreach ( $pages as $slug => $page ) {
	$ids[ $slug ] = seed_page( $slug, $page[0], $page[1] );
}

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $ids['home'] );
update_option( 'page_for_posts', $ids['blog'] );
update_option( 'wp_page_for_privacy_policy', $ids['privacy'] );
update_option( 'posts_per_page', 6 );

// Placeholder blog posts.
$lorem = '<!-- wp:paragraph --><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class="wp-block-heading">A subheading</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p><!-- /wp:paragraph -->';
for ( $i = 1; $i <= 7; $i++ ) {
	$slug = "lorem-post-$i";
	if ( get_page_by_path( $slug, OBJECT, 'post' ) ) {
		continue;
	}
	wp_insert_post(
		array(
			'post_title'   => "Lorem post $i",
			'post_name'    => $slug,
			'post_status'  => 'publish',
			'post_content' => $lorem,
			'post_excerpt' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.',
		)
	);
}

/**
 * Rebuilds a menu from [label, target] pairs: a page slug, or a path starting with "/".
 */
function seed_menu( $name, $location, $items, $ids ) {
	$menu = wp_get_nav_menu_object( $name );
	$id   = $menu ? $menu->term_id : wp_create_nav_menu( $name );
	foreach ( (array) wp_get_nav_menu_items( $id ) as $old ) {
		wp_delete_post( $old->ID, true );
	}
	foreach ( $items as $item ) {
		$args = array(
			'menu-item-title'  => $item[0],
			'menu-item-status' => 'publish',
		);
		if ( isset( $ids[ $item[1] ] ) ) {
			$args += array(
				'menu-item-type'      => 'post_type',
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $ids[ $item[1] ],
			);
		} else {
			$args += array(
				'menu-item-type' => 'custom',
				'menu-item-url'  => home_url( $item[1] ),
			);
		}
		wp_update_nav_menu_item( $id, 0, $args );
	}
	$locations              = get_theme_mod( 'nav_menu_locations', array() );
	$locations[ $location ] = $id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

seed_menu( 'Main menu', 'primary', array( array( 'Shop', '/shop/' ), array( 'About', 'about' ), array( 'Blog', 'blog' ), array( 'Contacts', 'contacts' ) ), $ids );
seed_menu( 'Footer: shop', 'footer-shop', array( array( 'All products', '/shop/' ), array( 'Cart', '/cart/' ), array( 'My account', '/my-account/' ) ), $ids );
seed_menu( 'Footer: company', 'footer-company', array( array( 'About us', 'about' ), array( 'Contacts', 'contacts' ), array( 'Blog', 'blog' ) ), $ids );
seed_menu( 'Footer: help', 'footer-help', array( array( 'Delivery and payment', 'delivery' ), array( 'Returns', 'returns' ), array( 'FAQ', 'faq' ), array( 'Privacy policy', 'privacy' ), array( 'Terms and conditions', 'terms' ) ), $ids );

echo 'Pages: ' . count( $ids ) . ', menus: 4' . "\n";
