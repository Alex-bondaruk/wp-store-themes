<?php
/**
 * Tests for the sale badge percentage (spec 0018).
 *
 * @package StoreKit
 */

namespace StoreKit\Tests\Unit;

use Brain\Monkey\Functions;
use PHPUnit\Framework\Attributes\DataProvider;
use StoreKit\SaleBadge;

require_once dirname( __DIR__, 2 ) . '/wp-content/plugins/store-kit/includes/class-salebadge.php';

// Spec: docs/specs/0018-sale-percentage.md (S0018-AC5: the percentage is an integer from 1 to 99, or 0 for no badge text).
final class SaleBadgeTest extends TestCase {

	/**
	 * Rows: regular, sale, expected percent.
	 *
	 * @return array<string, array{0: float, 1: float, 2: int}>
	 */
	public static function prices(): array {
		return array(
			'a fifth off'            => array( 1000.0, 800.0, 20 ),
			'rounds to nearest'      => array( 300.0, 200.0, 33 ),
			'half a percent rounds'  => array( 1000.0, 995.0, 1 ),
			'negligible'             => array( 1000.0, 999.5, 0 ),
			'almost free'            => array( 1000.0, 0.0, 99 ),
			'sale above regular'     => array( 100.0, 150.0, 0 ),
			'sale equals regular'    => array( 100.0, 100.0, 0 ),
			'no regular price'       => array( 0.0, 0.0, 0 ),
			'negative sale'          => array( 100.0, -5.0, 0 ),
			'cheap with big cut'     => array( 1.0, 0.01, 99 ),
		);
	}

	#[DataProvider( 'prices' )]
	public function test_percent_is_an_integer_between_0_and_99( float $regular, float $sale, int $expected ): void {
		$percent = SaleBadge::percent( $regular, $sale );

		$this->assertSame( $expected, $percent );
		$this->assertGreaterThanOrEqual( 0, $percent );
		$this->assertLessThanOrEqual( 99, $percent );
	}

	public function test_swap_block_text_replaces_visible_and_screen_reader_text(): void {
		Functions\stubs( array( 'esc_html' ) );
		$html = '<div class="wc-block-components-product-sale-badge"><span class="wc-block-components-product-sale-badge__text" aria-hidden="true">Sale</span><span class="screen-reader-text">Product on sale: Sale</span></div>';

		$this->assertSame(
			'<div class="wc-block-components-product-sale-badge"><span class="wc-block-components-product-sale-badge__text" aria-hidden="true">−20%</span><span class="screen-reader-text">Product on sale: −20%</span></div>',
			SaleBadge::swap_block_text( $html, '−20%' )
		);
	}

	public function test_swap_block_text_leaves_other_markup_alone(): void {
		Functions\stubs( array( 'esc_html' ) );
		$this->assertSame( '<p>Hello</p>', SaleBadge::swap_block_text( '<p>Hello</p>', '−20%' ) );
	}
}

