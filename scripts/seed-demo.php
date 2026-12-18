<?php
// Generic demo products for development and the E2E test. Do NOT run on the live site.
// Run via scripts/seed-demo.sh [--clean]. Idempotent (keyed by SKU).

// The seed overwrites content. A real host reports the environment type "production" (the default), and the
// local and CI stacks set "local" in docker-compose.yml, so this stops a seed run aimed at the wrong site.
if ( 'production' === wp_get_environment_type() && ! getenv( 'STOREKIT_ALLOW_SEED' ) ) {
	WP_CLI::error( 'Refusing to seed: the environment type is production. Set WP_ENVIRONMENT_TYPE=local on a development site, or STOREKIT_ALLOW_SEED=1 to override on purpose.' );
}

$clean = getenv( 'DEMO_CLEAN' );
$meta  = '_' . getenv( 'CODE_PREFIX' ) . '_demo';

$ids = wc_get_products(
	array(
		'limit'      => -1,
		'return'     => 'ids',
		'meta_key'   => $meta, // phpcs:ignore
		'meta_value' => '1', // phpcs:ignore
	)
);
if ( $clean ) {
	foreach ( $ids as $id ) {
		wp_delete_post( $id, true );
	}
	echo 'Demo products removed: ' . count( $ids ) . "\n";
	return;
}

// Four categories (site content, so Ukrainian names) and sale prices make the catalog look like a real one.
$category_ids = array();
foreach ( array( 'Новинки', 'Для дому', 'Аксесуари', 'Подарунки' ) as $category_name ) {
	$term           = term_exists( $category_name, 'product_cat' ) ? get_term_by( 'name', $category_name, 'product_cat' ) : wp_insert_term( $category_name, 'product_cat' );
	$category_ids[] = (int) ( is_array( $term ) ? $term['term_id'] : $term->term_id );
}

// Global product attributes. Taxonomies are registered by hand because WooCommerce reads them on `init`, which
// has already run when this script starts.
$attribute_taxonomies = array();
foreach ( array(
	'memory'      => 'Memory',
	'screen-size' => 'Screen size',
	'colour'      => 'Colour',
) as $slug => $label ) {
	if ( ! wc_attribute_taxonomy_id_by_name( $slug ) ) {
		wc_create_attribute(
			array(
				'name'         => $label,
				'slug'         => $slug,
				'type'         => 'select',
				'order_by'     => 'menu_order',
				'has_archives' => false,
			)
		);
	}
	$taxonomy = wc_attribute_taxonomy_name( $slug );
	if ( ! taxonomy_exists( $taxonomy ) ) {
		register_taxonomy(
			$taxonomy,
			'product',
			array(
				'hierarchical' => false,
				'show_ui'      => false,
				'query_var'    => true,
				'rewrite'      => false,
			)
		);
	}
	$attribute_taxonomies[ $slug ] = $taxonomy;
}

$created = 0;
for ( $i = 1; $i <= 12; $i++ ) {
	$sku        = sprintf( 'DEMO-%03d', $i );
	$product_id = wc_get_product_id_by_sku( $sku );
	$product    = $product_id ? wc_get_product( $product_id ) : new WC_Product_Simple();
	if ( ! $product_id ) {
		$product->set_name( "Demo product $i" );
		$product->set_sku( $sku );
		$product->set_regular_price( (string) ( 100 * $i ) );
		$product->set_status( 'publish' );
		++$created;
	}
	// Stock is reset on every run: the checkout tests buy demo products and would otherwise sell them out.
	$product->set_manage_stock( true );
	$product->set_stock_quantity( 10 );
	$product->update_meta_data( $meta, '1' );
	// Every third product is on sale; categories rotate. Set on every run so older demo products catch up.
	$product->set_sale_price( 0 === $i % 3 ? (string) ( 80 * $i ) : '' );
	$product->set_category_ids( array( $category_ids[ $i % 4 ] ) );
	// Global attributes (taxonomies pa_*): they give the comparison table content (spec 0012) and can be filtered
	// (spec 0013). Memory and screen size vary; colour repeats on purpose.
	$values     = array(
		'memory'      => array( '8 GB', '16 GB', '32 GB' )[ $i % 3 ],
		'screen-size' => array( '13"', '15"', '17"' )[ $i % 3 ],
		'colour'      => 'Black',
	);
	$attributes = array();
	$position   = 0;
	foreach ( $attribute_taxonomies as $slug => $taxonomy ) {
		$term      = term_exists( $values[ $slug ], $taxonomy ) ? get_term_by( 'name', $values[ $slug ], $taxonomy ) : wp_insert_term( $values[ $slug ], $taxonomy );
		$attribute = new WC_Product_Attribute();
		$attribute->set_id( wc_attribute_taxonomy_id_by_name( $taxonomy ) );
		$attribute->set_name( $taxonomy );
		$attribute->set_options( array( (int) ( is_array( $term ) ? $term['term_id'] : $term->term_id ) ) );
		$attribute->set_position( $position++ );
		$attribute->set_visible( true );
		$attribute->set_variation( false );
		$attributes[] = $attribute;
	}
	$product->set_attributes( $attributes );
	$product->save();
}
// A variable product and a sold-out one for the sticky add-to-cart bar (spec 0016). Their names stay clear of
// "Demo product N" so the search and catalog tests keep their counts.
if ( ! wc_get_product_id_by_sku( 'DEMO-VAR' ) ) {
	$variable = new WC_Product_Variable();
	$variable->set_name( 'Sample variable laptop' );
	$variable->set_sku( 'DEMO-VAR' );
	$variable->set_status( 'publish' );
	$variable->update_meta_data( $meta, '1' );
	$option = new WC_Product_Attribute();
	$option->set_name( 'Configuration' );
	$option->set_options( array( 'Basic', 'Pro' ) );
	$option->set_position( 0 );
	$option->set_visible( true );
	$option->set_variation( true );
	$variable->set_attributes( array( $option ) );
	$variable->save();
	foreach ( array(
		'Basic' => '3000',
		'Pro'   => '4500',
	) as $value => $price ) {
		$variation = new WC_Product_Variation();
		$variation->set_parent_id( $variable->get_id() );
		$variation->set_attributes( array( 'configuration' => $value ) );
		$variation->set_regular_price( $price );
		$variation->set_status( 'publish' );
		$variation->save();
	}
	WC_Product_Variable::sync( $variable->get_id() );
}
if ( ! wc_get_product_id_by_sku( 'DEMO-SOLD' ) ) {
	$sold = new WC_Product_Simple();
	$sold->set_name( 'Sample sold-out laptop' );
	$sold->set_sku( 'DEMO-SOLD' );
	$sold->set_regular_price( '3500' );
	$sold->set_manage_stock( false );
	$sold->set_stock_status( 'outofstock' );
	$sold->set_status( 'publish' );
	$sold->update_meta_data( $meta, '1' );
	$sold->save();
}

// Stock states for the stock notice (spec 0017): low stock, and a product that does not count its stock.
foreach ( array(
	'DEMO-LOW'       => array( 'Sample low-stock laptop', true, 2 ),
	'DEMO-UNCOUNTED' => array( 'Sample uncounted laptop', false, 0 ),
) as $stock_sku => $stock_row ) {
	$stock_id = wc_get_product_id_by_sku( $stock_sku );
	$stocked  = $stock_id ? wc_get_product( $stock_id ) : new WC_Product_Simple();
	if ( ! $stock_id ) {
		$stocked->set_name( $stock_row[0] );
		$stocked->set_sku( $stock_sku );
		$stocked->set_regular_price( '2500' );
		$stocked->set_status( 'publish' );
	}
	$stocked->update_meta_data( $meta, '1' );
	$stocked->set_manage_stock( $stock_row[1] );
	if ( $stock_row[1] ) {
		$stocked->set_stock_quantity( $stock_row[2] );
		$stocked->set_low_stock_amount( 3 );
	} else {
		$stocked->set_stock_status( 'instock' );
	}
	$stocked->save();
	wp_set_object_terms( $stocked->get_id(), $category_ids[0], 'product_cat' );
}

// Sale kinds for the percentage badge (spec 0018): the Pro variation of the variable product is 35% off, and a
// product with a negligible discount keeps the plain "Sale" text. Every third demo product is 20% off already.
$variable_id = wc_get_product_id_by_sku( 'DEMO-VAR' );
if ( $variable_id ) {
	foreach ( wc_get_product( $variable_id )->get_children() as $variation_id ) {
		$variation = wc_get_product( $variation_id );
		if ( '4500' === $variation->get_regular_price() ) {
			$variation->set_sale_price( '2925' );
			$variation->save();
		}
	}
	WC_Product_Variable::sync( $variable_id );
}
$tiny_id = wc_get_product_id_by_sku( 'DEMO-TINY' );
$tiny    = $tiny_id ? wc_get_product( $tiny_id ) : new WC_Product_Simple();
if ( ! $tiny_id ) {
	$tiny->set_name( 'Sample tiny-sale laptop' );
	$tiny->set_sku( 'DEMO-TINY' );
	$tiny->set_status( 'publish' );
}
$tiny->update_meta_data( $meta, '1' );
$tiny->set_manage_stock( false );
$tiny->set_stock_status( 'instock' );
$tiny->set_regular_price( '1000' );
$tiny->set_sale_price( '999.5' );
$tiny->save();
wp_set_object_terms( $tiny->get_id(), $category_ids[0], 'product_cat' );

// A product with two generated images for the lightbox (spec 0023). Hidden from the catalog, search and filters so
// their counts stay as they are; it is reached by its address, /product/demo-lightbox/. Idempotent.
$gallery_id = wc_get_product_id_by_sku( 'DEMO-GALLERY' );
$gallery    = $gallery_id ? wc_get_product( $gallery_id ) : new WC_Product_Simple();
if ( ! $gallery_id ) {
	$gallery->set_name( 'Sample gallery laptop' );
	$gallery->set_slug( 'demo-lightbox' );
	$gallery->set_sku( 'DEMO-GALLERY' );
	$gallery->set_regular_price( '2800' );
	$gallery->set_status( 'publish' );
	$gallery->set_catalog_visibility( 'hidden' );
}
$gallery->update_meta_data( $meta, '1' );
$gallery->set_manage_stock( false );
$gallery->set_stock_status( 'instock' );
if ( ! $gallery->get_image_id() && function_exists( 'imagecreatetruecolor' ) ) {
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$attachment_ids = array();
	foreach ( array( array( 40, 90, 160 ), array( 160, 90, 40 ) ) as $index => $rgb ) {
		$canvas = imagecreatetruecolor( 1600, 1200 );
		imagefill( $canvas, 0, 0, imagecolorallocate( $canvas, $rgb[0], $rgb[1], $rgb[2] ) );
		imagestring( $canvas, 5, 20, 20, 'Gallery image ' . ( $index + 1 ), imagecolorallocate( $canvas, 255, 255, 255 ) );
		ob_start();
		imagejpeg( $canvas, null, 85 );
		$bytes  = (string) ob_get_clean();
		$upload = wp_upload_bits( 'demo-gallery-' . ( $index + 1 ) . '.jpg', null, $bytes );
		if ( ! empty( $upload['error'] ) ) {
			continue;
		}
		$attachment_id = wp_insert_attachment(
			array(
				'post_mime_type' => 'image/jpeg',
				'post_title'     => 'Gallery image ' . ( $index + 1 ),
				'post_status'    => 'inherit',
			),
			$upload['file'],
			$gallery->get_id()
		);
		wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $upload['file'] ) );
		update_post_meta( $attachment_id, '_wp_attachment_image_alt', 'Gallery image ' . ( $index + 1 ) );
		$attachment_ids[] = $attachment_id;
	}
	if ( $attachment_ids ) {
		$gallery->set_image_id( array_shift( $attachment_ids ) );
		$gallery->set_gallery_image_ids( $attachment_ids );
	}
}
$gallery->save();
wp_set_object_terms( $gallery->get_id(), $category_ids[0], 'product_cat' );

// Keep them out of "Uncategorized", which would otherwise show up as the first category in the filters.
foreach ( array( 'DEMO-VAR', 'DEMO-SOLD' ) as $extra_sku ) {
	$extra_id = wc_get_product_id_by_sku( $extra_sku );
	if ( $extra_id ) {
		wp_set_object_terms( $extra_id, $category_ids[0], 'product_cat' );
	}
}

echo "Demo products created: $created, total demo products: " . count( wc_get_products( array( 'limit' => -1, 'return' => 'ids', 'meta_key' => $meta, 'meta_value' => '1' ) ) ) . "\n"; // phpcs:ignore

// Cash on delivery as the test gateway, so an order can be placed on dev and CI stacks (S0001-AC3).
update_option(
	'woocommerce_cod_settings',
	array(
		'enabled'            => 'yes',
		'title'              => 'Cash on delivery',
		'description'        => 'Pay when the order arrives.',
		'enable_for_methods' => array(),
	)
);

// One approved review on the first demo product, so the Reviews tab has something to style (S0009-AC4). Idempotent.
$first_id = wc_get_product_id_by_sku( 'DEMO-001' );
if ( $first_id && ! get_comments( array( 'post_id' => $first_id, 'meta_key' => '_storekit_demo_comment', 'count' => true ) ) ) { // phpcs:ignore
	$review_id = wp_insert_comment(
		array(
			'comment_post_ID'      => $first_id,
			'comment_type'         => 'review',
			'comment_author'       => 'Demo customer',
			'comment_author_email' => 'customer@example.com',
			'comment_content'      => 'Good quality and quick delivery. Demo review.',
			'comment_approved'     => 1,
		)
	);
	if ( $review_id ) {
		add_comment_meta( $review_id, 'rating', 5 );
		add_comment_meta( $review_id, '_storekit_demo_comment', '1' );
	}
}

// A customer for the logged-in wishlist test (S0011-AC5). Development and CI only; the password is public on purpose.
if ( ! get_user_by( 'login', 'demo-customer' ) ) {
	wp_insert_user(
		array(
			'user_login' => 'demo-customer',
			'user_email' => 'demo-customer@example.com',
			'user_pass'  => 'demo-customer-pass',
			'role'       => 'customer',
		)
	);
}

// Flat rate plus free delivery from 1000 in the catch-all shipping zone (spec 0019); development and CI only.
// Without the flat rate a cart under the threshold would have no shipping option and checkout would stop.
$zone = new WC_Shipping_Zone( 0 );
$ids  = wp_list_pluck( $zone->get_shipping_methods(), 'id' );
if ( ! in_array( 'flat_rate', $ids, true ) ) {
	$zone->add_shipping_method( 'flat_rate' );
}
if ( ! in_array( 'free_shipping', $ids, true ) ) {
	$instance = $zone->add_shipping_method( 'free_shipping' );
	update_option(
		'woocommerce_free_shipping_' . $instance . '_settings',
		array(
			'title'            => 'Free shipping',
			'requires'         => 'min_amount',
			'min_amount'       => '1000',
			'ignore_discounts' => 'no',
		)
	);
}
