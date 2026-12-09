<?php
/**
 * Tests for the sticky add-to-cart bar rules (spec 0016).
 *
 * @package StoreKit
 */

namespace StoreKit\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use StoreKit\StickyCart;

require_once dirname( __DIR__, 2 ) . '/wp-content/plugins/store-kit/includes/class-stickycart.php';

final class StickyCartTest extends TestCase {

	/**
	 * Rows: purchasable, in stock, type, expected.
	 *
	 * @return array<string, array{0: bool, 1: bool, 2: string, 3: bool}>
	 */
	public static function products(): array {
		return array(
			'simple in stock'        => array( true, true, 'simple', true ),
			'variable in stock'      => array( true, true, 'variable', true ),
			'sold out'               => array( true, false, 'simple', false ),
			'not purchasable'        => array( false, true, 'simple', false ),
			'grouped'                => array( true, true, 'grouped', false ),
			'external'               => array( true, true, 'external', false ),
		);
	}

	#[DataProvider( 'products' )]
	public function test_applies_to( bool $purchasable, bool $in_stock, string $type, bool $expected ): void {
		$product = \Mockery::mock( 'WC_Product' );
		$product->shouldReceive( 'is_purchasable' )->andReturn( $purchasable );
		$product->shouldReceive( 'is_in_stock' )->andReturn( $in_stock );
		$product->shouldReceive( 'is_type' )->andReturnUsing(
			static fn( $types ): bool => in_array( $type, (array) $types, true )
		);
		$this->assertSame( $expected, StickyCart::applies_to( $product ) );
	}
}
