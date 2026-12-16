<?php
/**
 * Tests for where the image lightbox script loads (spec 0025).
 *
 * @package StoreKit
 */

namespace StoreKit\Tests\Unit;

use Brain\Monkey\Functions;
use PHPUnit\Framework\Attributes\DataProvider;
use StoreKit\ImageLightbox;

require_once dirname( __DIR__, 2 ) . '/wp-content/plugins/store-kit/includes/class-imagelightbox.php';

final class ImageLightboxTest extends TestCase {

	/**
	 * Rows: theme opted in, is a product page, expected.
	 *
	 * @return array<string, array{0: bool, 1: bool, 2: bool}>
	 */
	public static function pages(): array {
		return array(
			'opted in, product page' => array( true, true, true ),
			'opted in, other page'   => array( true, false, false ),
			'not opted in, product'  => array( false, true, false ),
		);
	}

	#[DataProvider( 'pages' )]
	public function test_applies_to( bool $supported, bool $product, bool $expected ): void {
		Functions\when( 'current_theme_supports' )->justReturn( $supported );
		Functions\when( 'is_product' )->justReturn( $product );
		$this->assertSame( $expected, ImageLightbox::applies() );
	}
}
