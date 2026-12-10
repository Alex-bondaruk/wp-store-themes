<?php
/**
 * Tests for the stock notice states (spec 0017).
 *
 * @package StoreKit
 */

namespace StoreKit\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use StoreKit\Stock;

require_once dirname( __DIR__, 2 ) . '/wp-content/plugins/store-kit/includes/class-stock.php';

final class StockTest extends TestCase {

	/**
	 * Rows: in stock, backorder, managed, quantity, threshold, expected state, expected quantity.
	 *
	 * @return array<string, array{0: bool, 1: bool, 2: bool, 3: int|null, 4: int, 5: string, 6: int|null}>
	 */
	public static function products(): array {
		return array(
			'plenty'              => array( true, false, true, 50, 3, 'in-stock', null ),
			'at the threshold'    => array( true, false, true, 3, 3, 'low', 3 ),
			'below the threshold' => array( true, false, true, 2, 3, 'low', 2 ),
			'one left'            => array( true, false, true, 1, 3, 'low', 1 ),
			'threshold off'       => array( true, false, true, 1, 0, 'in-stock', null ),
			'not managed'         => array( true, false, false, null, 3, 'in-stock', null ),
			'sold out'            => array( false, false, true, 0, 3, 'out', null ),
			'backorder'           => array( true, true, true, 0, 3, 'backorder', null ),
		);
	}

	#[DataProvider( 'products' )]
	public function test_state( bool $in_stock, bool $backorder, bool $managed, ?int $quantity, int $threshold, string $state, ?int $shown ): void {
		$product = \Mockery::mock( 'WC_Product' );
		$product->shouldReceive( 'is_in_stock' )->andReturn( $in_stock );
		$product->shouldReceive( 'is_on_backorder' )->andReturn( $backorder );
		$product->shouldReceive( 'managing_stock' )->andReturn( $managed );
		$product->shouldReceive( 'get_stock_quantity' )->andReturn( $quantity );
		$product->shouldReceive( 'get_low_stock_amount' )->andReturn( $threshold );

		$this->assertSame(
			array(
				'state'    => $state,
				'quantity' => $shown,
			),
			Stock::state( $product )
		);
	}
}
