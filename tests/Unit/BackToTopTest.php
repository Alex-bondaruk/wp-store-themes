<?php
/**
 * Tests for where the back-to-top button appears (spec 0024).
 *
 * @package StoreKit
 */

namespace StoreKit\Tests\Unit;

use Brain\Monkey\Functions;
use PHPUnit\Framework\Attributes\DataProvider;
use StoreKit\BackToTop;

require_once dirname( __DIR__, 2 ) . '/wp-content/plugins/store-kit/includes/class-backtotop.php';

final class BackToTopTest extends TestCase {

	/**
	 * Rows: theme opted in, is cart, is checkout, expected.
	 *
	 * @return array<string, array{0: bool, 1: bool, 2: bool, 3: bool}>
	 */
	public static function pages(): array {
		return array(
			'opted in, ordinary page' => array( true, false, false, true ),
			'opted in, cart'          => array( true, true, false, false ),
			'opted in, checkout'      => array( true, false, true, false ),
			'not opted in'            => array( false, false, false, false ),
		);
	}

	#[DataProvider( 'pages' )]
	public function test_applies_to( bool $supported, bool $cart, bool $checkout, bool $expected ): void {
		Functions\when( 'current_theme_supports' )->justReturn( $supported );
		Functions\when( 'is_cart' )->justReturn( $cart );
		Functions\when( 'is_checkout' )->justReturn( $checkout );
		Functions\when( 'is_admin' )->justReturn( false );
		$this->assertSame( $expected, BackToTop::applies() );
	}

	public function test_does_not_apply_in_the_admin(): void {
		Functions\when( 'current_theme_supports' )->justReturn( true );
		Functions\when( 'is_cart' )->justReturn( false );
		Functions\when( 'is_checkout' )->justReturn( false );
		Functions\when( 'is_admin' )->justReturn( true );
		$this->assertFalse( BackToTop::applies() );
	}
}
