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
