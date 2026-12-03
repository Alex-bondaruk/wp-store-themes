<?php
/**
 * Outgoing email: sends through the SMTP server named in the environment, when one is set.
 *
 * @package StoreKit
 */

namespace StoreKit;

defined( 'ABSPATH' ) || exit;

/**
 * Configures PHPMailer from STOREKIT_SMTP_* constants or environment variables.
 */
class Mailer {

	/**
	 * Hooks the mail configuration.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_action( 'phpmailer_init', array( self::class, 'configure' ) );
		add_filter( 'wp_mail_from', array( self::class, 'from_address' ) );
		add_filter( 'wp_mail_from_name', array( self::class, 'from_name' ) );
		add_action(
			'wp_mail_failed',
			static function ( $error ): void {
				self::log( is_object( $error ) && method_exists( $error, 'get_error_message' ) ? (string) $error->get_error_message() : 'unknown error' );
			}
		);
	}

	/**
	 * Reads one setting: a constant from wp-config.php wins over an environment variable.
	 *
	 * @param string $name    Setting name, e.g. "STOREKIT_SMTP_HOST".
	 * @param string $fallback Returned when neither is set.
	 * @return string
	 */
	public static function setting( string $name, string $fallback = '' ): string {
		if ( defined( $name ) ) {
			return (string) constant( $name );
		}

		$value = getenv( $name );

		return false === $value || '' === $value ? $fallback : $value;
	}

	/**
	 * Points PHPMailer at the configured SMTP server. Without a host it changes nothing.
	 *
	 * @param \PHPMailer\PHPMailer\PHPMailer $phpmailer The mailer WordPress is about to use.
	 * @return void
	 */
	public static function configure( $phpmailer ): void {
		$host = self::setting( 'STOREKIT_SMTP_HOST' );
		if ( '' === $host ) {
			return;
		}

		$secure = strtolower( self::setting( 'STOREKIT_SMTP_SECURE' ) );
		$user   = self::setting( 'STOREKIT_SMTP_USER' );

		// phpcs:disable WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- PHPMailer's own property names.
		$phpmailer->isSMTP();
		$phpmailer->Host       = $host;
		$phpmailer->Port       = (int) self::setting( 'STOREKIT_SMTP_PORT', '587' );
		$phpmailer->SMTPSecure = in_array( $secure, array( 'tls', 'ssl' ), true ) ? $secure : '';
		// Without encryption (a local mail catcher) PHPMailer must not try to upgrade the connection.
		$phpmailer->SMTPAutoTLS = '' !== $phpmailer->SMTPSecure;
		$phpmailer->SMTPAuth    = '' !== $user;

		if ( '' !== $user ) {
			$phpmailer->Username = $user;
			$phpmailer->Password = self::setting( 'STOREKIT_SMTP_PASSWORD' );
		}
		// phpcs:enable WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase
	}

	/**
	 * Sender address from the settings, when it is a valid email.
	 *
	 * @param string $from Address WordPress would use.
	 * @return string
	 */
	public static function from_address( $from ): string {
		$configured = self::setting( 'STOREKIT_MAIL_FROM' );

		return is_email( $configured ) ? $configured : (string) $from;
	}

	/**
	 * Sender name from the settings.
	 *
	 * @param string $name Name WordPress would use.
	 * @return string
	 */
	public static function from_name( $name ): string {
		$configured = self::setting( 'STOREKIT_MAIL_FROM_NAME' );

		return '' !== $configured ? $configured : (string) $name;
	}

	/**
	 * Writes a send failure to the PHP error log, with the password removed.
	 *
	 * @param string $message Error message.
	 * @return void
	 */
	public static function log( string $message ): void {
		$password = self::setting( 'STOREKIT_SMTP_PASSWORD' );
		if ( '' !== $password ) {
			$message = str_replace( $password, '[redacted]', $message );
		}

		// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- A failed send must leave a trace.
		error_log( 'Store Kit mail failed: ' . $message );
	}
}
