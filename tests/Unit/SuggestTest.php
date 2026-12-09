<?php
/**
 * Tests for the search suggestions: cleaning of the typed text.
 *
 * @package StoreKit
 */

namespace StoreKit\Tests\Unit;

use Brain\Monkey\Functions;
use PHPUnit\Framework\Attributes\DataProvider;
use StoreKit\Suggest;

require_once dirname( __DIR__, 2 ) . '/wp-content/plugins/store-kit/includes/class-suggest.php';

// Spec: docs/specs/0015-search-suggestions.md (S0015-AC1, AC2: what reaches the product search).
final class SuggestTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		Functions\when( 'sanitize_text_field' )->alias( static fn( $v ): string => trim( strip_tags( (string) $v ) ) );
	}

	/**
	 * @return array<string, array{0: mixed, 1: string}>
	 */
	public static function queries(): array {
		return array(
			'plain'             => array( 'laptop', 'laptop' ),
			'spaces collapsed'  => array( '  gaming   laptop ', 'gaming laptop' ),
			'tags removed'      => array( '<b>mouse</b>', 'mouse' ),
			'not a string'      => array( array( 'x' ), '' ),
			'empty'             => array( '', '' ),
			'cut to the limit'  => array( str_repeat( 'a', 100 ), str_repeat( 'a', 60 ) ),
			'multibyte is safe' => array( str_repeat( 'ж', 100 ), str_repeat( 'ж', 60 ) ),
		);
	}

	/**
	 * @param mixed  $raw      Raw value.
	 * @param string $expected Expected text.
	 */
	#[DataProvider( 'queries' )]
	public function test_clean_query( $raw, string $expected ): void {
		$this->assertSame( $expected, Suggest::clean_query( $raw ) );
	}
}
