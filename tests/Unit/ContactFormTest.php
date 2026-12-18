<?php
/**
 * Tests for the contact form: validation, spam checks, sending and what is stored.
 *
 * @package StoreKit
 */

namespace StoreKit\Tests\Unit;

use Brain\Monkey\Functions;
use PHPUnit\Framework\Attributes\DataProvider;
use StoreKit\ContactForm;

require_once dirname( __DIR__, 2 ) . '/wp-content/plugins/store-kit/includes/class-settings.php';
require_once dirname( __DIR__, 2 ) . '/wp-content/plugins/store-kit/includes/class-contactform.php';

// Spec: docs/specs/0007-contact-form.md (S0007-AC2, S0007-AC3, S0007-AC4, S0007-AC5).
final class ContactFormTest extends TestCase {

	private const NOW = 1800000000;

	/** @var array<string, mixed> Transients written during a test. */
	private array $transients = array();

	protected function setUp(): void {
		parent::setUp();
		$this->transients = array();

		Functions\when( 'wp_hash' )->alias( static fn( string $data ): string => md5( $data ) );
		Functions\when( 'wp_verify_nonce' )->justReturn( 1 );
		Functions\when( 'sanitize_text_field' )->alias( static fn( string $s ): string => trim( strip_tags( $s ) ) );
		Functions\when( 'sanitize_textarea_field' )->alias( static fn( string $s ): string => trim( strip_tags( $s ) ) );
		// The real function drops anything that is not a valid address character, newlines included.
		Functions\when( 'sanitize_email' )->alias( static fn( string $e ): string => 1 === preg_match( '/^[^\s@,;<>]+@[^\s@,;<>]+$/', $e ) ? $e : '' );
		Functions\when( 'is_email' )->alias( static fn( string $e ) => false !== filter_var( $e, FILTER_VALIDATE_EMAIL ) ? $e : false );
		Functions\when( 'get_option' )->justReturn( 'admin@example.com' );
		Functions\when( 'get_field' )->justReturn( '' );
		Functions\when( 'apply_filters' )->alias( static fn( string $tag, $value ) => $value );
		Functions\when( 'get_transient' )->alias( fn( string $key ) => $this->transients[ $key ] ?? false );
		Functions\when(
			'set_transient'
		)->alias(
			function ( string $key, $value ) {
				$this->transients[ $key ] = $value;
				return true;
			}
		);
	}

	/**
	 * A complete valid submission; each test overrides what it checks.
	 *
	 * @param array<string, mixed> $override Fields to replace.
	 * @return array<string, mixed>
	 */
	private function input( array $override = array() ): array {
		return array_merge(
			array(
				'storekit_nonce'   => 'nonce',
				'storekit_ts'      => ContactForm::timestamp_token( self::NOW - 30 ),
				'storekit_name'    => 'Olena Shevchenko',
				'storekit_email'   => 'olena@example.com',
				'storekit_message' => 'Hello, do you deliver to Lviv?',
				'storekit_website' => '',
			),
			$override
		);
	}

	public function test_a_valid_submission_sends_one_email_to_the_admin_address(): void {
		Functions\expect( 'wp_mail' )
			->once()
			->with(
				'admin@example.com',
				\Mockery::on( static fn( string $s ): bool => str_contains( $s, 'Olena Shevchenko' ) ),
				\Mockery::on( static fn( string $b ): bool => str_contains( $b, 'Do you deliver' ) || str_contains( $b, 'do you deliver' ) ),
				array( 'Reply-To: olena@example.com' )
			)
			->andReturn( true );

		$this->assertSame( 'sent', ContactForm::process( $this->input(), '203.0.113.7', self::NOW ) );
	}

	public function test_the_store_email_from_the_settings_is_the_recipient(): void {
		Functions\when( 'get_field' )->justReturn( 'shop@example.com' );
		Functions\expect( 'wp_mail' )->once()->with( 'shop@example.com', \Mockery::any(), \Mockery::any(), \Mockery::any() )->andReturn( true );

		$this->assertSame( 'sent', ContactForm::process( $this->input(), '203.0.113.7', self::NOW ) );
	}

	public function test_a_failing_mail_transport_is_reported(): void {
		Functions\when( 'wp_mail' )->justReturn( false );

		$this->assertSame( 'failed', ContactForm::process( $this->input(), '203.0.113.7', self::NOW ) );
	}

	/**
	 * @return array<string, array<int, array<string, string>>>
	 */
	public static function invalid_inputs(): array {
		return array(
			'empty name'         => array( array( 'storekit_name' => '' ) ),
			'one-letter name'    => array( array( 'storekit_name' => 'O' ) ),
			'too long name'      => array( array( 'storekit_name' => str_repeat( 'a', 101 ) ) ),
			'empty email'        => array( array( 'storekit_email' => '' ) ),
			'email without @'    => array( array( 'storekit_email' => 'olena.example.com' ) ),
			'header injection'   => array( array( 'storekit_email' => "olena@example.com\nBcc: spam@example.org" ) ),
			'short message'      => array( array( 'storekit_message' => 'Hi' ) ),
			'too long message'   => array( array( 'storekit_message' => str_repeat( 'x', 3001 ) ) ),
		);
	}

	/**
	 * @param array<string, string> $override Invalid field.
	 */
	#[DataProvider( 'invalid_inputs' )]
	public function test_invalid_input_sends_nothing(array $override): void {
		Functions\expect( 'wp_mail' )->never();

		$this->assertSame( 'invalid', ContactForm::process( $this->input( $override ), '203.0.113.7', self::NOW ) );
	}

	public function test_a_bad_nonce_sends_nothing(): void {
		Functions\when( 'wp_verify_nonce' )->justReturn( false );
		Functions\expect( 'wp_mail' )->never();

		$this->assertSame( 'expired', ContactForm::process( $this->input(), '203.0.113.7', self::NOW ) );
	}

	public function test_a_filled_honeypot_sends_nothing(): void {
		Functions\expect( 'wp_mail' )->never();

		$this->assertSame( 'spam', ContactForm::process( $this->input( array( 'storekit_website' => 'http://spam.example' ) ), '203.0.113.7', self::NOW ) );
	}

	public function test_a_submission_faster_than_three_seconds_sends_nothing(): void {
		Functions\expect( 'wp_mail' )->never();
		$fast = $this->input( array( 'storekit_ts' => ContactForm::timestamp_token( self::NOW - 1 ) ) );

		$this->assertSame( 'spam', ContactForm::process( $fast, '203.0.113.7', self::NOW ) );
	}

	public function test_a_forged_or_old_timestamp_sends_nothing(): void {
		Functions\expect( 'wp_mail' )->never();
		$forged = $this->input( array( 'storekit_ts' => ( self::NOW - 60 ) . '.deadbeef' ) );
		$old    = $this->input( array( 'storekit_ts' => ContactForm::timestamp_token( self::NOW - 90000 ) ) );
		$none   = $this->input( array( 'storekit_ts' => '' ) );

		$this->assertSame( 'expired', ContactForm::process( $forged, '203.0.113.7', self::NOW ) );
		$this->assertSame( 'expired', ContactForm::process( $old, '203.0.113.7', self::NOW ) );
		$this->assertSame( 'expired', ContactForm::process( $none, '203.0.113.7', self::NOW ) );
	}

	public function test_a_fourth_message_within_the_window_from_one_address_is_dropped(): void {
		// Three from the first address, then one from another address.
		Functions\expect( 'wp_mail' )->times( 4 )->andReturn( true );

		for ( $i = 0; $i < 3; $i++ ) {
			$this->assertSame( 'sent', ContactForm::process( $this->input(), '203.0.113.7', self::NOW ) );
		}
		$this->assertSame( 'spam', ContactForm::process( $this->input(), '203.0.113.7', self::NOW ) );
		// Another address is not affected.
		$this->assertSame( 'sent', ContactForm::process( $this->input(), '198.51.100.9', self::NOW ) );
	}

	public function test_the_recipient_filter_can_change_the_address(): void {
		Functions\when( 'apply_filters' )->alias( static fn( string $tag, $value ) => 'storekit_contact_form_recipient' === $tag ? 'custom@example.com' : $value );
		Functions\expect( 'wp_mail' )->once()->with( 'custom@example.com', \Mockery::any(), \Mockery::any(), \Mockery::any() )->andReturn( true );

		$this->assertSame( 'sent', ContactForm::process( $this->input(), '203.0.113.7', self::NOW ) );
	}

	public function test_nothing_but_a_hashed_rate_limit_counter_is_stored(): void {
		Functions\expect( 'update_option' )->never();
		Functions\expect( 'add_option' )->never();
		Functions\expect( 'wp_insert_post' )->never();
		Functions\when( 'wp_mail' )->justReturn( true );

		ContactForm::process( $this->input(), '203.0.113.7', self::NOW );

		$this->assertCount( 1, $this->transients );
		foreach ( $this->transients as $key => $value ) {
			$this->assertStringNotContainsString( '203.0.113.7', $key );
			$this->assertSame( 1, $value );
		}
		$this->assertStringNotContainsString( 'olena', implode( '', array_keys( $this->transients ) ) );
	}

	public function test_the_client_address_is_the_connection_address_by_default(): void {
		Functions\when( 'wp_unslash' )->returnArg();
		$_SERVER['REMOTE_ADDR'] = '203.0.113.9';
		$this->assertSame( '203.0.113.9', ContactForm::client_ip() );
		unset( $_SERVER['REMOTE_ADDR'] );
	}

	public function test_the_host_can_map_the_client_address_behind_a_proxy(): void {
		Functions\when( 'wp_unslash' )->returnArg();
		Functions\when( 'apply_filters' )->alias(
			static fn( string $tag, $value ) => 'storekit_client_ip' === $tag ? '198.51.100.7' : $value
		);
		$_SERVER['REMOTE_ADDR'] = '10.0.0.1';
		$this->assertSame( '198.51.100.7', ContactForm::client_ip() );
		unset( $_SERVER['REMOTE_ADDR'] );
	}
}
