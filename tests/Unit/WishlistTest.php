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

// Spec: docs/specs/0011-wishlist.md (S0011-AC3: only valid product IDs reach the page; privacy export and eraser).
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

	public function test_user_ids_reads_the_saved_list(): void {
		Functions\when( 'get_user_meta' )->justReturn( array( 7, '9', 7, 0 ) );
		$this->assertSame( array( 7, 9 ), Wishlist::user_ids( 5 ) );
	}

	public function test_user_ids_ignores_a_corrupt_value(): void {
		Functions\when( 'get_user_meta' )->justReturn( 'junk' );
		$this->assertSame( array(), Wishlist::user_ids( 5 ) );
	}

	public function test_a_published_product_is_listable(): void {
		Functions\when( 'get_post_type' )->justReturn( 'product' );
		Functions\when( 'get_post_status' )->justReturn( 'publish' );
		Functions\when( 'post_password_required' )->justReturn( false );
		$this->assertTrue( Wishlist::is_listable( 7 ) );
	}

	public function test_a_password_protected_product_is_not_listable(): void {
		Functions\when( 'get_post_type' )->justReturn( 'product' );
		Functions\when( 'get_post_status' )->justReturn( 'publish' );
		Functions\when( 'post_password_required' )->justReturn( true );
		$this->assertFalse( Wishlist::is_listable( 7 ) );
	}

	public function test_a_variation_is_not_listable(): void {
		Functions\when( 'get_post_type' )->justReturn( 'product_variation' );
		Functions\when( 'get_post_status' )->justReturn( 'publish' );
		Functions\when( 'post_password_required' )->justReturn( false );
		$this->assertFalse( Wishlist::is_listable( 7 ) );
	}

	public function test_an_unpublished_product_is_not_listable(): void {
		Functions\when( 'get_post_type' )->justReturn( 'product' );
		Functions\when( 'get_post_status' )->justReturn( 'draft' );
		Functions\when( 'post_password_required' )->justReturn( false );
		$this->assertFalse( Wishlist::is_listable( 7 ) );
	}

	public function test_export_lists_the_products(): void {
		Functions\when( 'get_user_by' )->justReturn( (object) array( 'ID' => 5 ) );
		Functions\when( 'get_user_meta' )->justReturn( array( 7, 9 ) );
		Functions\when( 'get_the_title' )->alias( static fn( int $id ): string => "Product $id" );
		$result = Wishlist::export_data( 'a@example.com' );
		$this->assertTrue( $result['done'] );
		$this->assertSame( 'Product 7, Product 9', $result['data'][0]['data'][0]['value'] );
	}

	public function test_export_is_empty_for_an_unknown_email(): void {
		Functions\when( 'get_user_by' )->justReturn( false );
		$this->assertSame( array(), Wishlist::export_data( 'x@example.com' )['data'] );
	}

	public function test_erase_deletes_the_list(): void {
		Functions\when( 'get_user_by' )->justReturn( (object) array( 'ID' => 5 ) );
		Functions\when( 'get_user_meta' )->justReturn( array( 7 ) );
		Functions\expect( 'delete_user_meta' )->once()->with( 5, Wishlist::META_KEY );
		$this->assertTrue( Wishlist::erase_data( 'a@example.com' )['items_removed'] );
	}

	public function test_erase_does_nothing_without_a_list(): void {
		Functions\when( 'get_user_by' )->justReturn( (object) array( 'ID' => 5 ) );
		Functions\when( 'get_user_meta' )->justReturn( '' );
		Functions\expect( 'delete_user_meta' )->never();
		$this->assertFalse( Wishlist::erase_data( 'a@example.com' )['items_removed'] );
	}
}
