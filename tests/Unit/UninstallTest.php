<?php
/**
 * Tests for what the plugin removes on uninstall.
 *
 * @package StoreKit
 */

namespace StoreKit\Tests\Unit;

use Brain\Monkey\Functions;

final class UninstallTest extends TestCase {

	public function test_it_removes_wishlists_and_cached_data_and_nothing_else(): void {
		if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
			define( 'WP_UNINSTALL_PLUGIN', 'store-kit/store-kit.php' );
		}

		$queries         = array();
		$wpdb            = new class( $queries ) {
			public string $options = 'wp_options';
			/** @var array<int, string> */
			public array $queries;

			public function __construct( array &$queries ) {
				$this->queries = &$queries;
			}

			public function esc_like( string $text ): string {
				return addcslashes( $text, '_%\\' );
			}

			public function prepare( string $query, string ...$args ): string {
				return vsprintf( str_replace( '%s', "'%s'", $query ), $args );
			}

			public function query( string $query ): int {
				$this->queries[] = $query;
				return 1;
			}
		};
		$GLOBALS['wpdb'] = $wpdb;

		$meta = array();
		Functions\when( 'delete_metadata' )->alias(
			static function ( ...$args ) use ( &$meta ): bool {
				$meta[] = $args;
				return true;
			}
		);

		require dirname( __DIR__, 2 ) . '/wp-content/plugins/store-kit/uninstall.php';

		// The wishlist of every user, by the key the plugin writes.
		$this->assertSame( array( array( 'user', 0, 'storekit_wishlist', '', true ) ), $meta );
		// Only the plugin's own transients and their timeouts; the settings options are not touched.
		$this->assertCount( 1, $queries );
		$this->assertStringContainsString( "'\\_transient\\_storekit\\_%'", $queries[0] );
		$this->assertStringContainsString( "'\\_transient\\_timeout\\_storekit\\_%'", $queries[0] );
		$this->assertStringNotContainsString( 'options_storekit', $queries[0] );

		unset( $GLOBALS['wpdb'] );
	}
}
