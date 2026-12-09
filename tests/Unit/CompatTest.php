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
}
