<?php
/**
 * Tests for the free shipping progress arithmetic (spec 0019).
 *
 * @package StoreKit
 */

namespace StoreKit\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use StoreKit\ShippingProgress;

require_once dirname( __DIR__, 2 ) . '/wp-content/plugins/store-kit/includes/class-shippingprogress.php';

final class ShippingProgressTest extends TestCase {

	/**
	 * Rows: subtotal, threshold, expected share, expected remaining (S0019-AC4).
	 *
	 * @return array<string, array{0: float, 1: float, 2: int, 3: float}>
	 */
	public static function carts(): array {
		return array(
			'empty'         => array( 0.0, 1000.0, 0, 1000.0 ),
			'partial'       => array( 650.0, 1000.0, 65, 350.0 ),
			'just below'    => array( 999.99, 1000.0, 99, 0.01 ),
			'exactly'       => array( 1000.0, 1000.0, 100, 0.0 ),
			'above'         => array( 2500.0, 1000.0, 100, 0.0 ),
			'negative cart' => array( -50.0, 1000.0, 0, 1050.0 ),
			'no threshold'  => array( 500.0, 0.0, 0, 0.0 ),
		);
	}

	#[DataProvider( 'carts' )]
	public function test_share_and_remaining( float $subtotal, float $threshold, int $share, float $remaining ): void {
		$this->assertSame( $share, ShippingProgress::share( $subtotal, $threshold ) );
		$this->assertEqualsWithDelta( $remaining, ShippingProgress::remaining( $subtotal, $threshold ), 0.001 );
		$this->assertGreaterThanOrEqual( 0, ShippingProgress::share( $subtotal, $threshold ) );
		$this->assertLessThanOrEqual( 100, ShippingProgress::share( $subtotal, $threshold ) );
	}
}
