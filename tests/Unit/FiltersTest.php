<?php
/**
 * Tests for the catalog filters: the addresses the form and the active filters produce.
 *
 * @package StoreKit
 */

namespace StoreKit\Tests\Unit;

use Brain\Monkey\Functions;
use StoreKit\Filters;

require_once dirname( __DIR__, 2 ) . '/wp-content/plugins/store-kit/includes/class-filters.php';

// Spec: docs/specs/0013-catalog-filters.md (S0013-AC1 to AC3: the address carries exactly the arguments WooCommerce reads).
final class FiltersTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		$_GET = array();
		Functions\when( 'is_product_category' )->justReturn( false );
		Functions\when( 'wc_get_page_permalink' )->justReturn( 'https://example.test/shop/' );
		Functions\when( 'add_query_arg' )->alias(
			static fn( array $args, string $url ): string => $args ? $url . '?' . rawurldecode( http_build_query( $args ) ) : $url
		);
	}

	protected function tearDown(): void {
		$_GET = array();
		parent::tearDown();
	}

	public function test_empty_state_gives_the_plain_list_address(): void {
		$state = array(
			'min'   => '',
			'max'   => '',
			'cat'   => '',
			'attrs' => array(),
		);
		$this->assertSame( 'https://example.test/shop/', Filters::url_for( $state ) );
	}

	public function test_state_becomes_woocommerce_arguments(): void {
		$state = array(
			'min'   => '100',
			'max'   => '300',
			'cat'   => 'laptops',
			'attrs' => array( 'pa_memory' => array( '16-gb', '8-gb' ) ),
		);
		$this->assertSame(
			'https://example.test/shop/?min_price=100&max_price=300&product_cat=laptops&filter_memory=16-gb,8-gb&query_type_memory=or',
			Filters::url_for( $state )
		);
	}

	public function test_attributes_without_values_are_left_out(): void {
		$state = array(
			'min'   => '',
			'max'   => '',
			'cat'   => '',
			'attrs' => array( 'pa_memory' => array() ),
		);
		$this->assertSame( 'https://example.test/shop/', Filters::url_for( $state ) );
	}

	public function test_sorting_is_kept_when_filters_change(): void {
		$_GET['orderby'] = 'price';
		Functions\when( 'wp_unslash' )->returnArg();
		Functions\when( 'sanitize_key' )->alias( static fn( $v ): string => strtolower( (string) $v ) );
		$state = array(
			'min'   => '',
			'max'   => '50',
			'cat'   => '',
			'attrs' => array(),
		);
		$this->assertSame( 'https://example.test/shop/?max_price=50&orderby=price', Filters::url_for( $state ) );
	}

	public function test_a_redirect_keeps_arguments_that_are_not_filters(): void {
		Functions\when( 'wp_unslash' )->returnArg();
		Functions\when( 'sanitize_key' )->alias( static fn( $v ): string => strtolower( (string) $v ) );
		Functions\when( 'sanitize_text_field' )->returnArg();
		$query = array(
			'min_price'         => '',
			'max_price'         => '50',
			'product_cat'       => 'laptops',
			'paged'             => '2',
			'orderby'           => 'price',
			'filter_colour'     => 'red',
			'query_type_colour' => 'or',
			'rating_filter'     => '4',
			'utm_source'        => 'mail',
			'nested'            => array( 'a' => 'b' ),
		);
		$this->assertSame(
			array(
				'rating_filter' => '4',
				'utm_source'    => 'mail',
			),
			Filters::carried_args( $query )
		);
	}
}
