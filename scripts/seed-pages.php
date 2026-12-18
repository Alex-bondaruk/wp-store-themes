<?php
// Default pages, menus, blog posts and settings built from the active theme's patterns.
// With Polylang, every language gets its own set, built in that language's locale and linked as translations.
// Idempotent: items are found by a seed key (post meta) per language, menus are rebuilt.
// Do NOT run on a live site: it overwrites the content of these pages.

// The seed overwrites content. A real host reports the environment type "production" (the default), and the
// local and CI stacks set "local" in docker-compose.yml, so this stops a seed run aimed at the wrong site.
if ( 'production' === wp_get_environment_type() && ! getenv( 'STOREKIT_ALLOW_SEED' ) ) {
	WP_CLI::error( 'Refusing to seed: the environment type is production. Set WP_ENVIRONMENT_TYPE=local on a development site, or STOREKIT_ALLOW_SEED=1 to override on purpose.' );
}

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
	if ( ! $pattern && wp_is_block_theme() && ! file_exists( get_theme_file_path( "patterns/$name.php" ) ) ) {
		// A block theme gets its pages slice by slice (docs/specs/0010-block-theme.md); the page stays empty until then.
		WP_CLI::warning( "Pattern $theme/$name does not exist yet; the page is left empty." );
		return '';
	}
	if ( ! $pattern ) {
		WP_CLI::error( "Pattern $theme/$name is not registered. Is the theme active and WP_DEVELOPMENT_MODE=theme set?" );
	}
	// The registry caches the content of the first language it renders, so the pattern file is run again.
	$file = get_theme_file_path( "patterns/$name.php" );
	if ( ! file_exists( $file ) ) {
		return $pattern['content'];
	}
	ob_start();
	include $file;
	return ob_get_clean();
}

$titles   = array(
	'home'     => array(
		'en' => 'Home',
		'uk' => 'Головна',
	),
	'about'    => array(
		'en' => 'About us',
		'uk' => 'Про нас',
	),
	'contacts' => array(
		'en' => 'Contacts',
		'uk' => 'Контакти',
	),
	'delivery' => array(
		'en' => 'Delivery and payment',
		'uk' => 'Доставка й оплата',
	),
	'returns'  => array(
		'en' => 'Returns',
		'uk' => 'Повернення',
	),
	'faq'      => array(
		'en' => 'FAQ',
		'uk' => 'Часті запитання',
	),
	'privacy'  => array(
		'en' => 'Privacy policy',
		'uk' => 'Політика конфіденційності',
	),
	'terms'    => array(
		'en' => 'Terms and conditions',
		'uk' => 'Умови користування',
	),
	'blog'     => array(
		'en' => 'Blog',
		'uk' => 'Блог',
	),
	'wishlist' => array(
		'en' => 'Wishlist',
		'uk' => 'Обране',
	),
	'compare'  => array(
		'en' => 'Compare',
		'uk' => 'Порівняння',
	),
);
$patterns = array(
	'home'     => array( 'home-hero', 'home-picks', 'home-highlights' ),
	'about'    => array( 'company-about' ),
	'contacts' => array( 'company-contacts' ),
	'delivery' => array( 'company-delivery' ),
	'returns'  => array( 'company-returns' ),
	'faq'      => array( 'company-faq' ),
	'privacy'  => array( 'legal-privacy' ),
	'terms'    => array( 'legal-terms' ),
	'blog'     => array(),
	'wishlist' => array(),
	'compare'  => array(),
);
// Pages whose content is a plugin shortcode (spec 0011).
$shortcodes = array(
	'wishlist' => '[storekit_wishlist]',
	'compare'  => '[storekit_compare]',
);
$menus      = array(
	'primary'        => array( 'Main menu', array( array( 'Shop', 'Магазин', '/shop/' ), array( 'About', 'Про нас', 'about' ), array( 'Blog', 'Блог', 'blog' ), array( 'Contacts', 'Контакти', 'contacts' ) ) ),
	'footer-shop'    => array( 'Footer: shop', array( array( 'All products', 'Усі товари', '/shop/' ), array( 'Cart', 'Кошик', '/cart/' ), array( 'My account', 'Мій обліковий запис', '/my-account/' ), array( 'Wishlist', 'Обране', 'wishlist' ), array( 'Compare', 'Порівняння', 'compare' ) ) ),
	'footer-company' => array( 'Footer: company', array( array( 'About us', 'Про нас', 'about' ), array( 'Contacts', 'Контакти', 'contacts' ), array( 'Blog', 'Блог', 'blog' ) ) ),
	'footer-help'    => array( 'Footer: help', array( array( 'Delivery and payment', 'Доставка й оплата', 'delivery' ), array( 'Returns', 'Повернення', 'returns' ), array( 'FAQ', 'Часті запитання', 'faq' ), array( 'Privacy policy', 'Політика конфіденційності', 'privacy' ), array( 'Terms and conditions', 'Умови користування', 'terms' ) ) ),
);
$lorem      = '<!-- wp:paragraph --><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class="wp-block-heading">A subheading</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p><!-- /wp:paragraph -->';
$excerpt    = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.';

$has_pll = function_exists( 'pll_languages_list' ) && function_exists( 'pll_set_post_language' );
$langs   = array();
if ( $has_pll ) {
	foreach ( pll_languages_list( array( 'fields' => '' ) ) as $l ) {
		$langs[ $l->slug ] = $l->locale;
	}
}
if ( ! $langs ) {
	$default_slug           = substr( get_locale(), 0, 2 );
	$langs[ $default_slug ] = get_locale();
}
$default_lang = $has_pll ? pll_default_language() : key( $langs );

/**
 * Finds a seeded item by key and language; adopts an unkeyed item with the same slug in the default language.
 */
function seed_find( $type, $key, $slug, $lang, $default_lang ) {
	$found = get_posts(
		array(
			'post_type'        => $type,
			'post_status'      => 'any',
			'numberposts'      => 1,
			'fields'           => 'ids',
			'meta_key'         => '_seed_key', // phpcs:ignore
			'meta_value'       => "$key|$lang", // phpcs:ignore
			'suppress_filters' => true,
		)
	);
	if ( $found ) {
		return (int) $found[0];
	}
	if ( $lang === $default_lang ) {
		$legacy = get_page_by_path( $slug, OBJECT, $type );
		if ( $legacy && ! get_post_meta( $legacy->ID, '_seed_key', true ) ) {
			return (int) $legacy->ID;
		}
	}
	return 0;
}

/**
 * Creates or updates an item, tags it with the seed key and sets its language.
 */
function seed_item( $type, $key, $slug, $lang, $default_lang, $args ) {
	$args += array(
		'post_type'   => $type,
		'post_status' => 'publish',
		'post_name'   => $slug,
	);
	// Translations need their own slug: the same slug in two languages is redirected to the first one.
	$slug              = $lang === $default_lang ? $slug : "$slug-$lang";
	$args['post_name'] = $slug;
	$id                = seed_find( $type, $key, $slug, $lang, $default_lang );
	if ( $id ) {
		$args['ID'] = $id;
		wp_update_post( $args );
	} else {
		$id = wp_insert_post( $args );
	}
	update_post_meta( $id, '_seed_key', "$key|$lang" );
	if ( function_exists( 'pll_set_post_language' ) ) {
		pll_set_post_language( $id, $lang );
	}
	return (int) $id;
}

$ids   = array(); // [key][lang] => page ID.
$posts = array(); // [number][lang] => post ID.

foreach ( $langs as $lang => $locale ) {
	switch_to_locale( $locale );

	foreach ( $titles as $key => $by_lang ) {
		$content = '';
		foreach ( $patterns[ $key ] as $name ) {
			$content .= seed_pattern( $registry, $theme, $name ) . "\n\n";
		}
		$content             .= $shortcodes[ $key ] ?? '';
		$ids[ $key ][ $lang ] = seed_item(
			'page',
			$key,
			$key,
			$lang,
			$default_lang,
			array(
				'post_title'   => $by_lang[ $lang ] ?? $by_lang['en'],
				'post_content' => trim( $content ),
			)
		);
	}

	for ( $i = 1; $i <= 7; $i++ ) {
		$posts[ $i ][ $lang ] = seed_item(
			'post',
			"lorem-post-$i",
			"lorem-post-$i",
			$lang,
			$default_lang,
			array(
				'post_title'   => "Lorem post $i",
				'post_content' => $lorem,
				'post_excerpt' => $excerpt,
			)
		);
	}

	restore_previous_locale();
}

// One approved comment on the first post, so the comment styles have content (S0009-AC1). Idempotent.
foreach ( $posts[1] as $post_id ) {
	if ( ! get_comments( array( 'post_id' => $post_id, 'meta_key' => '_storekit_demo_comment', 'count' => true ) ) ) { // phpcs:ignore
		$comment_id = wp_insert_comment(
			array(
				'comment_post_ID'      => $post_id,
				'comment_author'       => 'Demo reader',
				'comment_author_email' => 'reader@example.com',
				'comment_content'      => 'A short demo comment to show how comments look.',
				'comment_approved'     => 1,
			)
		);
		if ( $comment_id ) {
			add_comment_meta( $comment_id, '_storekit_demo_comment', '1' );
		}
	}
}

if ( $has_pll && function_exists( 'pll_save_post_translations' ) ) {
	foreach ( $ids as $translations ) {
		pll_save_post_translations( $translations );
	}
	foreach ( $posts as $translations ) {
		pll_save_post_translations( $translations );
	}
}

// Cart and checkout content follows the theme type: blocks for a block theme (spec 0010), the classic shortcodes
// (the default of configure.sh) for classic themes. Seeding after a theme switch restores the matching pair.
$cart_pages = array(
	'cart'     => '<!-- wp:shortcode -->[woocommerce_cart]<!-- /wp:shortcode -->',
	'checkout' => '<!-- wp:shortcode -->[woocommerce_checkout]<!-- /wp:shortcode -->',
);
if ( wp_is_block_theme() ) {
	// The cart and checkout blocks need their inner blocks; WooCommerce builds the default markup (a protected method).
	foreach ( array(
		'cart'     => 'get_cart_block_content',
		'checkout' => 'get_checkout_block_content',
	) as $page_name => $method ) {
		try {
			$cart_pages[ $page_name ] = ( new ReflectionMethod( 'WC_Install', $method ) )->invoke( null );
		} catch ( ReflectionException $e ) {
			WP_CLI::error( "WooCommerce no longer provides WC_Install::$method; update the seed." );
		}
	}
}
foreach ( $cart_pages as $page_name => $page_content ) {
	$page_id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( $page_name ) : 0;
	if ( $page_id > 0 ) {
		wp_update_post(
			array(
				'ID'           => $page_id,
				'post_content' => $page_content,
			)
		);
	}
}

$front = $ids['home'][ $default_lang ];
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $front );
update_option( 'page_for_posts', $ids['blog'][ $default_lang ] );
update_option( 'wp_page_for_privacy_policy', $ids['privacy'][ $default_lang ] );
update_option( 'posts_per_page', 6 );

/**
 * Rebuilds one menu for one language; an item target is a page key or a path starting with "/".
 */
function seed_menu( $name, $items, $ids, $lang, $default_lang ) {
	$menu_name = $lang === $default_lang ? $name : "$name ($lang)";
	$menu      = wp_get_nav_menu_object( $menu_name );
	$id        = $menu ? $menu->term_id : wp_create_nav_menu( $menu_name );
	foreach ( (array) wp_get_nav_menu_items( $id ) as $old ) {
		wp_delete_post( $old->ID, true );
	}
	foreach ( $items as $item ) {
		$args   = array(
			'menu-item-title'  => 'uk' === $lang ? $item[1] : $item[0],
			'menu-item-status' => 'publish',
		);
		$target = $item[2];
		if ( isset( $ids[ $target ][ $lang ] ) ) {
			$args += array(
				'menu-item-type'      => 'post_type',
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $ids[ $target ][ $lang ],
			);
		} else {
			$args += array(
				'menu-item-type' => 'custom',
				'menu-item-url'  => home_url( $target ),
			);
		}
		wp_update_nav_menu_item( $id, 0, $args );
	}
	return (int) $id;
}

$polylang = get_option( 'polylang', array() );
foreach ( $menus as $location => $menu ) {
	foreach ( $langs as $lang => $locale ) {
		$menu_id = seed_menu( $menu[0], $menu[1], $ids, $lang, $default_lang );
		if ( $lang === $default_lang ) {
			$locations              = get_theme_mod( 'nav_menu_locations', array() );
			$locations[ $location ] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
		if ( $has_pll ) {
			$polylang['nav_menus'][ get_stylesheet() ][ $location ][ $lang ] = $menu_id;
		}
	}
}
if ( $has_pll ) {
	update_option( 'polylang', $polylang );
}

echo 'Languages: ' . implode( ', ', array_keys( $langs ) ) . ', pages per language: ' . count( $titles ) . ', menus: ' . ( count( $menus ) * count( $langs ) ) . "\n";
