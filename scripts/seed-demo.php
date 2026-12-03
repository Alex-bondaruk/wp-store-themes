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

$created = 0;
for ( $i = 1; $i <= 6; $i++ ) {
	$sku = sprintf( 'DEMO-%03d', $i );
	if ( wc_get_product_id_by_sku( $sku ) ) {
		continue;
	}
	$product = new WC_Product_Simple();
	$product->set_name( "Demo product $i" );
	$product->set_sku( $sku );
	$product->set_regular_price( (string) ( 100 * $i ) );
	$product->set_manage_stock( true );
	$product->set_stock_quantity( 10 );
	$product->set_status( 'publish' );
	$product->update_meta_data( $meta, '1' );
	$product->save();
	++$created;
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
