<?php
/**
 * Tests for recognising the Compare page in every language (spec 0012, the bar of spec 0026).
 *
 * @package StoreKit
 */

namespace StoreKit\Tests\Unit;

use Brain\Monkey\Functions;
use StoreKit\Compare;

require_once dirname( __DIR__, 2 ) . '/wp-content/plugins/store-kit/includes/class-compare.php';

final class CompareTest extends TestCase {

	public function test_the_page_with_the_compare_slug_is_the_compare_page(): void {
		Functions\when( 'is_page' )->alias( static fn( $page ): bool => 'compare' === $page );
		$this->assertTrue( Compare::is_compare_page() );
	}

	public function test_a_translation_of_the_compare_page_is_the_compare_page(): void {
		// The English page is post 2607 with the slug compare-en; the slug check alone does not find it.
		Functions\when( 'is_page' )->alias( static fn( $page ): bool => array( 2598, 2607 ) === $page );
		Functions\when( 'get_page_by_path' )->justReturn( (object) array( 'ID' => 2598 ) );
		Functions\when( 'pll_get_post_translations' )->justReturn(
			array(
				'uk' => 2598,
				'en' => 2607,
			)
		);
		$this->assertTrue( Compare::is_compare_page() );
	}

	public function test_another_page_is_not_the_compare_page(): void {
		Functions\when( 'is_page' )->justReturn( false );
		Functions\when( 'get_page_by_path' )->justReturn( (object) array( 'ID' => 2598 ) );
		Functions\when( 'pll_get_post_translations' )->justReturn(
			array(
				'uk' => 2598,
				'en' => 2607,
			)
		);
		$this->assertFalse( Compare::is_compare_page() );
	}

	public function test_a_site_without_a_compare_page_has_none_to_recognise(): void {
		Functions\when( 'is_page' )->justReturn( false );
		Functions\when( 'get_page_by_path' )->justReturn( null );
		$this->assertFalse( Compare::is_compare_page() );
	}
}
