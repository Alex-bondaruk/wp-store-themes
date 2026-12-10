<?php
/**
 * Tests for WooCommerce compatibility declarations.
 *
 * @package StoreKit
 */

namespace StoreKit\Tests\Unit;

use StoreKit\Compat;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;

require_once dirname( __DIR__, 2 ) . '/wp-content/plugins/store-kit/includes/class-compat.php';

final class CompatTest extends TestCase {

	// Separate process: the next test defines the WooCommerce class globally.
	#[RunInSeparateProcess]
	#[PreserveGlobalState( false )]
	public function test_declare_hpos_is_skipped_without_woocommerce(): void {
		$this->assertFalse( Compat::declare_hpos( '/plugin/store-kit.php' ) );
	}

	#[RunInSeparateProcess]
	#[PreserveGlobalState( false )]
	public function test_declare_hpos_sends_declaration_to_woocommerce(): void {
		$util = \Mockery::mock( 'alias:Automattic\WooCommerce\Utilities\FeaturesUtil' );
		$util->shouldReceive( 'declare_compatibility' )
			->once()
			->with( 'custom_order_tables', '/plugin/store-kit.php', true );

		$this->assertTrue( Compat::declare_hpos( '/plugin/store-kit.php' ) );
	}

	public function test_init_hooks_declaration_to_before_woocommerce_init(): void {
		Compat::init( '/plugin/store-kit.php' );

		$this->assertNotFalse( has_action( 'before_woocommerce_init' ) );
	}

	public function test_init_turns_avatars_off_so_no_request_goes_to_gravatar(): void {
		Compat::init( '/plugin/store-kit.php' );

		$this->assertNotFalse( has_filter( 'pre_option_show_avatars', '__return_zero' ) );
	}

	public function test_label_in_name_starts_the_label_with_the_visible_text(): void {
		$product = \Mockery::mock( 'WC_Product' );
		$product->shouldReceive( 'add_to_cart_text' )->andReturn( 'Оберіть опції' );
		$product->shouldReceive( 'get_name' )->andReturn( 'Laptop' );

		$this->assertSame( 'Оберіть опції: Laptop', Compat::label_in_name( 'Виберіть опції для Laptop', $product ) );
	}

	public function test_init_hooks_the_label_filter(): void {
		Compat::init( '/plugin/store-kit.php' );

		$this->assertNotFalse( has_filter( 'woocommerce_product_add_to_cart_description', array( Compat::class, 'label_in_name' ) ) );
	}
}
