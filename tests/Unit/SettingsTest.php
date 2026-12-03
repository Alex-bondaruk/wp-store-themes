<?php
/**
 * Tests for the store settings reader and field definitions.
 *
 * @package StoreKit
 */

namespace StoreKit\Tests\Unit;

use Brain\Monkey\Functions;
use StoreKit\Settings;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;

require_once dirname( __DIR__, 2 ) . '/wp-content/plugins/store-kit/includes/class-settings.php';

final class SettingsTest extends TestCase {

	// Separate process: the other tests define get_field globally.
	#[RunInSeparateProcess]
	#[PreserveGlobalState( false )]
	public function test_get_returns_the_default_without_scf(): void {
		$this->assertSame( 'fallback', Settings::get( 'phone', 'fallback' ) );
	}

	public function test_get_returns_the_stored_value(): void {
		Functions\expect( 'get_field' )->once()->with( 'storekit_phone', 'option' )->andReturn( '+380 00 000 00 00' );

		$this->assertSame( '+380 00 000 00 00', Settings::get( 'phone', 'fallback' ) );
	}

	public function test_get_returns_the_default_for_an_empty_value(): void {
		Functions\when( 'get_field' )->justReturn( '' );

		$this->assertSame( 'fallback', Settings::get( 'phone', 'fallback' ) );
	}

	public function test_get_returns_the_default_for_a_non_string_value(): void {
		Functions\when( 'get_field' )->justReturn( false );

		$this->assertSame( 'fallback', Settings::get( 'phone', 'fallback' ) );
	}

	public function test_fields_are_prefixed_and_have_unique_keys(): void {
		Functions\when( '__' )->returnArg();

		$fields = Settings::fields();
		$keys   = array_column( $fields, 'key' );

		$this->assertSame( $keys, array_unique( $keys ) );
		foreach ( $fields as $field ) {
			$this->assertStringStartsWith( 'storekit_', $field['name'] );
		}
	}

	public function test_init_hooks_the_registration_to_acf_init(): void {
		Settings::init();

		$this->assertNotFalse( has_action( 'acf/init', array( Settings::class, 'register' ) ) );
	}
}
