<?php
/**
 * Tests for the SMTP configuration read from the environment.
 *
 * @package StoreKit
 */

namespace StoreKit\Tests\Unit;

use Brain\Monkey\Functions;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use StoreKit\Mailer;

require_once dirname( __DIR__, 2 ) . '/wp-content/plugins/store-kit/includes/class-mailer.php';

// Spec: docs/specs/0008-smtp-and-mail-testing.md (S0008-AC1, S0008-AC2, S0008-AC3, S0008-AC4).
final class MailerTest extends TestCase {

	private const VARIABLES = array(
		'STOREKIT_SMTP_HOST',
		'STOREKIT_SMTP_PORT',
		'STOREKIT_SMTP_SECURE',
		'STOREKIT_SMTP_USER',
		'STOREKIT_SMTP_PASSWORD',
		'STOREKIT_MAIL_FROM',
		'STOREKIT_MAIL_FROM_NAME',
	);

	protected function setUp(): void {
		parent::setUp();
		foreach ( self::VARIABLES as $name ) {
			putenv( $name );
		}
	}

	protected function tearDown(): void {
		foreach ( self::VARIABLES as $name ) {
			putenv( $name );
		}
		parent::tearDown();
	}

	/**
	 * A stand-in for PHPMailer that records whether SMTP was switched on.
	 */
	private function mailer(): object {
		return new class() {
			public bool $smtp         = false;
			public string $Host       = '';
			public int $Port          = 25;
			public string $SMTPSecure = '';
			public bool $SMTPAutoTLS  = true;
			public bool $SMTPAuth     = false;
			public string $Username   = '';
			public string $Password   = '';

			public function isSMTP(): void {
				$this->smtp = true;
			}
		};
	}

	public function test_a_host_switches_the_mailer_to_smtp_with_credentials(): void {
		putenv( 'STOREKIT_SMTP_HOST=smtp.example.com' );
		putenv( 'STOREKIT_SMTP_PORT=465' );
		putenv( 'STOREKIT_SMTP_SECURE=SSL' );
		putenv( 'STOREKIT_SMTP_USER=postmaster' );
		putenv( 'STOREKIT_SMTP_PASSWORD=s3cret' );
		$mailer = $this->mailer();

		Mailer::configure( $mailer );

		$this->assertTrue( $mailer->smtp );
		$this->assertSame( 'smtp.example.com', $mailer->Host );
		$this->assertSame( 465, $mailer->Port );
		$this->assertSame( 'ssl', $mailer->SMTPSecure );
		$this->assertTrue( $mailer->SMTPAutoTLS );
		$this->assertTrue( $mailer->SMTPAuth );
		$this->assertSame( 'postmaster', $mailer->Username );
		$this->assertSame( 's3cret', $mailer->Password );
	}

	public function test_without_a_user_there_is_no_authentication_and_no_encryption(): void {
		putenv( 'STOREKIT_SMTP_HOST=mailpit' );
		putenv( 'STOREKIT_SMTP_PORT=1025' );
		$mailer = $this->mailer();

		Mailer::configure( $mailer );

		$this->assertTrue( $mailer->smtp );
		$this->assertSame( 1025, $mailer->Port );
		$this->assertSame( '', $mailer->SMTPSecure );
		$this->assertFalse( $mailer->SMTPAutoTLS );
		$this->assertFalse( $mailer->SMTPAuth );
		$this->assertSame( '', $mailer->Password );
	}

	public function test_the_port_defaults_to_587(): void {
		putenv( 'STOREKIT_SMTP_HOST=smtp.example.com' );
		$mailer = $this->mailer();

		Mailer::configure( $mailer );

		$this->assertSame( 587, $mailer->Port );
	}

	public function test_without_a_host_the_mailer_is_left_alone(): void {
		$mailer = $this->mailer();

		Mailer::configure( $mailer );

		$this->assertFalse( $mailer->smtp );
		$this->assertSame( '', $mailer->Host );
		$this->assertSame( 25, $mailer->Port );
	}

	// Separate process: a constant cannot be undefined afterwards.
	#[RunInSeparateProcess]
	#[PreserveGlobalState( false )]
	public function test_a_constant_wins_over_an_environment_variable(): void {
		putenv( 'STOREKIT_SMTP_HOST=from-environment.example.com' );
		define( 'STOREKIT_SMTP_HOST', 'from-constant.example.com' );

		$this->assertSame( 'from-constant.example.com', Mailer::setting( 'STOREKIT_SMTP_HOST' ) );
	}

	public function test_the_sender_comes_from_the_settings_when_valid(): void {
		Functions\when( 'is_email' )->alias( static fn( string $e ) => false !== filter_var( $e, FILTER_VALIDATE_EMAIL ) ? $e : false );
		putenv( 'STOREKIT_MAIL_FROM=shop@example.com' );
		putenv( 'STOREKIT_MAIL_FROM_NAME=Example Shop' );

		$this->assertSame( 'shop@example.com', Mailer::from_address( 'wordpress@localhost' ) );
		$this->assertSame( 'Example Shop', Mailer::from_name( 'WordPress' ) );
	}

	public function test_an_invalid_sender_falls_back_to_wordpress(): void {
		Functions\when( 'is_email' )->justReturn( false );
		putenv( 'STOREKIT_MAIL_FROM=not-an-email' );

		$this->assertSame( 'wordpress@localhost', Mailer::from_address( 'wordpress@localhost' ) );
		$this->assertSame( 'WordPress', Mailer::from_name( 'WordPress' ) );
	}

	public function test_a_failure_is_logged_without_the_password(): void {
		putenv( 'STOREKIT_SMTP_PASSWORD=s3cret' );
		$log = tempnam( sys_get_temp_dir(), 'storekit-log' );
		$old = ini_set( 'error_log', (string) $log );

		Mailer::log( 'SMTP Error: could not authenticate with s3cret' );

		ini_set( 'error_log', (string) $old );
		$written = (string) file_get_contents( (string) $log );
		unlink( (string) $log );

		$this->assertStringContainsString( 'Store Kit mail failed', $written );
		$this->assertStringContainsString( '[redacted]', $written );
		$this->assertStringNotContainsString( 's3cret', $written );
	}
}
