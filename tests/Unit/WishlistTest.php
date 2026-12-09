<?php
/**
 * Tests for the wishlist: parsing of the product ID list a visitor sends.
 *
 * @package StoreKit
 */

namespace StoreKit\Tests\Unit;

use Brain\Monkey\Functions;
use PHPUnit\Framework\Attributes\DataProvider;
use StoreKit\Wishlist;

require_once dirname( __DIR__, 2 ) . '/wp-content/plugins/store-kit/includes/class-wishlist.php';

// Spec: docs/specs/0011-wishlist.md (S0011-AC3: only valid product IDs reach the page).
final class WishlistTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		Functions\when( 'absint' )->alias( static fn( $v ): int => abs( (int) $v ) );
	}

	/**
	 * @return array<string, array{0: mixed, 1: int[]}>
	 */
	public static function id_lists(): array {
		return array(
			'plain list'         => array( '3,5,8', array( 3, 5, 8 ) ),
			'duplicates removed' => array( '3,5,3', array( 3, 5 ) ),
			'junk dropped'       => array( '3,abc,,0,5', array( 3, 5 ) ),
			'spaces trimmed'     => array( ' 3 , 5 ', array( 3, 5 ) ),
			'not a string'       => array( array( 1, 2 ), array() ),
			'empty'              => array( '', array() ),
		);
	}

	/**
	 * @param mixed $raw      Raw value.
	 * @param int[] $expected Expected IDs.
	 */
	#[DataProvider( 'id_lists' )]
	public function test_parse_ids( $raw, array $expected ): void {
		$this->assertSame( $expected, Wishlist::parse_ids( $raw ) );
	}

	public function test_parse_ids_is_capped(): void {
		$raw = implode( ',', range( 1, Wishlist::MAX_ITEMS + 20 ) );
		$this->assertCount( Wishlist::MAX_ITEMS, Wishlist::parse_ids( $raw ) );
	}
}
