<?php
// Generic demo products for development and the E2E test. Do NOT run on the live site.
// Run via scripts/seed-demo.sh [--clean]. Idempotent (keyed by SKU).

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

$created = 0;
for ( $i = 1; $i <= 12; $i++ ) {
	$sku        = sprintf( 'DEMO-%03d', $i );
	$product_id = wc_get_product_id_by_sku( $sku );
	$product    = $product_id ? wc_get_product( $product_id ) : new WC_Product_Simple();
	if ( ! $product_id ) {
		$product->set_name( "Demo product $i" );
		$product->set_sku( $sku );
		$product->set_regular_price( (string) ( 100 * $i ) );
		$product->set_manage_stock( true );
		$product->set_stock_quantity( 10 );
		$product->set_status( 'publish' );
		++$created;
	}
	$product->update_meta_data( $meta, '1' );
	// Every third product is on sale; categories rotate. Set on every run so older demo products catch up.
	$product->set_sale_price( 0 === $i % 3 ? (string) ( 80 * $i ) : '' );
	$product->set_category_ids( array( $category_ids[ $i % 4 ] ) );
	// Attributes give the comparison table content (spec 0012). Memory and screen size vary; colour repeats on purpose.
	$specs = array(
		'Memory'      => array( array( '8 GB', '16 GB', '32 GB' )[ $i % 3 ], 1 ),
		'Screen size' => array( array( '13"', '15"', '17"' )[ $i % 3 ], 2 ),
		'Colour'      => array( 'Black', 3 ),
	);
	$attributes = array();
	foreach ( $specs as $label => $spec ) {
		$attribute = new WC_Product_Attribute();
		$attribute->set_name( $label );
		$attribute->set_options( array( $spec[0] ) );
		$attribute->set_position( $spec[1] );
		$attribute->set_visible( true );
		$attribute->set_variation( false );
		$attributes[] = $attribute;
	}
	$product->set_attributes( $attributes );
	$product->save();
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
