<?php
/**
 * Contact form: a shortcode and an admin-post handler that emails the store. Nothing is stored.
 *
 * @package StoreKit
 */

namespace StoreKit;

defined( 'ABSPATH' ) || exit;

/**
 * Renders the form and turns a submission into one email.
 */
class ContactForm {

	public const ACTION       = 'storekit_contact';
	public const NONCE        = 'storekit_nonce';
	public const QUERY_ARG    = 'storekit_contact';
	public const MIN_SECONDS  = 3;
	public const MAX_SECONDS  = 86400;
	public const RATE_LIMIT   = 3;
	public const RATE_WINDOW  = 600;
	public const NAME_MAX     = 100;
	public const MESSAGE_MIN  = 10;
	public const MESSAGE_MAX  = 3000;
	private const STATUS_LIST = array( 'sent', 'invalid', 'expired', 'failed' );

	/**
	 * Registers the shortcode and the form handler (for visitors and logged-in users).
	 *
	 * @return void
	 */
	public static function init(): void {
		add_shortcode( 'storekit_contact_form', array( self::class, 'render' ) );
		add_action( 'admin_post_nopriv_' . self::ACTION, array( self::class, 'handle' ) );
		add_action( 'admin_post_' . self::ACTION, array( self::class, 'handle' ) );
	}

	/**
	 * Renders the form with the result of the last submission, if any.
	 *
	 * @return string
	 */
	public static function render(): string {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only status code from the redirect, checked against a whitelist.
		$status = isset( $_GET[ self::QUERY_ARG ] ) ? sanitize_key( wp_unslash( $_GET[ self::QUERY_ARG ] ) ) : '';

		ob_start();
		?>
		<form class="storekit-form" id="storekit-contact" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php echo wp_kses_post( self::status_message( $status ) ); ?>
			<input type="hidden" name="action" value="<?php echo esc_attr( self::ACTION ); ?>">
			<?php wp_nonce_field( self::ACTION, self::NONCE ); ?>
			<input type="hidden" name="storekit_ts" value="<?php echo esc_attr( self::timestamp_token( time() ) ); ?>">
			<div class="storekit-form__field">
				<label for="storekit-name"><?php esc_html_e( 'Your name', 'store-kit' ); ?></label>
				<input type="text" id="storekit-name" name="storekit_name" maxlength="<?php echo esc_attr( (string) self::NAME_MAX ); ?>" autocomplete="name" required>
			</div>
			<div class="storekit-form__field">
				<label for="storekit-email"><?php esc_html_e( 'Email', 'store-kit' ); ?></label>
				<input type="email" id="storekit-email" name="storekit_email" maxlength="254" autocomplete="email" required>
			</div>
			<div class="storekit-form__field">
				<label for="storekit-message"><?php esc_html_e( 'Message', 'store-kit' ); ?></label>
				<textarea id="storekit-message" name="storekit_message" rows="6" minlength="<?php echo esc_attr( (string) self::MESSAGE_MIN ); ?>" maxlength="<?php echo esc_attr( (string) self::MESSAGE_MAX ); ?>" required></textarea>
			</div>
			<div style="display:none" aria-hidden="true">
				<label for="storekit-website"><?php esc_html_e( 'Leave this field empty', 'store-kit' ); ?></label>
				<input type="text" id="storekit-website" name="storekit_website" tabindex="-1" autocomplete="off">
			</div>
			<button type="submit" class="storekit-form__submit wp-block-button__link"><?php esc_html_e( 'Send message', 'store-kit' ); ?></button>
		</form>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * Returns the address the rate limit is counted for.
	 *
	 * It is the connection address by default. Behind a CDN or reverse proxy that is the
	 * proxy, shared by every visitor, so the host maps its trusted header with the filter:
	 * add_filter( 'storekit_client_ip', fn( $ip ) => $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $ip );
	 * The plugin never reads forwarding headers itself, because a visitor can forge them.
	 *
	 * @return string
	 */
	public static function client_ip(): string {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';

		return (string) apply_filters( 'storekit_client_ip', $ip );
	}

	/**
	 * Handles the POST: processes the input and redirects back with a status code.
	 *
	 * @return void
	 */
	public static function handle(): void {
		$ip = self::client_ip();
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- The nonce is verified in process().
		$result = self::process( wp_unslash( $_POST ), $ip, time() );

		// A bot gets the same answer as a visitor, so it learns nothing.
		$status = 'spam' === $result ? 'sent' : $result;
		$back   = wp_get_referer();
		$back   = $back ? $back : home_url( '/' );
		$back   = remove_query_arg( self::QUERY_ARG, $back );

		wp_safe_redirect( add_query_arg( self::QUERY_ARG, $status, $back ) . '#storekit-contact' );
		exit;
	}

	/**
	 * Validates a submission and sends the email.
	 *
	 * @param array<string, mixed> $input Unslashed POST data.
	 * @param string               $ip    Visitor address (used only as a rate-limit key hash).
	 * @param int                  $now   Current time.
	 * @return string One of: sent, invalid, expired, failed, spam.
	 */
	public static function process( array $input, string $ip, int $now ): string {
		$nonce = isset( $input[ self::NONCE ] ) && is_string( $input[ self::NONCE ] ) ? $input[ self::NONCE ] : '';
		if ( ! wp_verify_nonce( $nonce, self::ACTION ) ) {
			return 'expired';
		}

		if ( isset( $input['storekit_website'] ) && '' !== $input['storekit_website'] ) {
			return 'spam';
		}

		$token = isset( $input['storekit_ts'] ) && is_string( $input['storekit_ts'] ) ? $input['storekit_ts'] : '';
		$age   = self::token_age( $token, $now );
		if ( null === $age || $age > self::MAX_SECONDS ) {
			return 'expired';
		}
		if ( $age < self::MIN_SECONDS ) {
			return 'spam';
		}

		$name    = self::text( $input, 'storekit_name' );
		$email   = isset( $input['storekit_email'] ) && is_string( $input['storekit_email'] ) ? sanitize_email( $input['storekit_email'] ) : '';
		$message = isset( $input['storekit_message'] ) && is_string( $input['storekit_message'] ) ? sanitize_textarea_field( $input['storekit_message'] ) : '';

		$name_length    = mb_strlen( $name );
		$message_length = mb_strlen( $message );
		if ( $name_length < 2 || $name_length > self::NAME_MAX || ! is_email( $email ) || $message_length < self::MESSAGE_MIN || $message_length > self::MESSAGE_MAX ) {
			return 'invalid';
		}

		if ( self::rate_limited( $ip ) ) {
			return 'spam';
		}

		$to = apply_filters( 'storekit_contact_form_recipient', Settings::get( 'email', (string) get_option( 'admin_email' ) ) );
		if ( ! is_string( $to ) || ! is_email( $to ) ) {
			return 'failed';
		}

		$subject = sprintf(
			/* translators: %s: the visitor's name. */
			__( 'New message from %s', 'store-kit' ),
			$name
		);
		$body = sprintf(
			/* translators: 1: name, 2: email, 3: message. */
			__( "Name: %1\$s\nEmail: %2\$s\n\n%3\$s", 'store-kit' ),
			$name,
			$email,
			$message
		);

		// Reply-To holds only the validated address, so no header can be injected.
		$sent = wp_mail( $to, $subject, $body, array( 'Reply-To: ' . $email ) );

		return $sent ? 'sent' : 'failed';
	}

	/**
	 * Signed timestamp the form carries, so a bot cannot invent an old one.
	 *
	 * @param int $time Time the form was rendered.
	 * @return string
	 */
	public static function timestamp_token( int $time ): string {
		return $time . '.' . wp_hash( 'storekit-contact|' . $time );
	}

	/**
	 * Seconds since the form was rendered, or null when the token is missing or forged.
	 *
	 * @param string $token Value of the timestamp field.
	 * @param int    $now   Current time.
	 * @return int|null
	 */
	public static function token_age( string $token, int $now ): ?int {
		$parts = explode( '.', $token );
		if ( 2 !== count( $parts ) || ! ctype_digit( $parts[0] ) ) {
			return null;
		}
		if ( ! hash_equals( wp_hash( 'storekit-contact|' . $parts[0] ), $parts[1] ) ) {
			return null;
		}

		return $now - (int) $parts[0];
	}

	/**
	 * Counts this attempt and tells whether the address has sent too many.
	 *
	 * @param string $ip Visitor address.
	 * @return bool
	 */
	private static function rate_limited( string $ip ): bool {
		// Only a hash of the address is used as the key, and it expires with the window.
		$key   = 'storekit_cf_' . substr( wp_hash( $ip ), 0, 32 );
		$count = (int) get_transient( $key );
		if ( $count >= self::RATE_LIMIT ) {
			return true;
		}
		set_transient( $key, $count + 1, self::RATE_WINDOW );

		return false;
	}

	/**
	 * Reads one single-line text field.
	 *
	 * @param array<string, mixed> $input Input array.
	 * @param string               $key   Field name.
	 * @return string
	 */
	private static function text( array $input, string $key ): string {
		return isset( $input[ $key ] ) && is_string( $input[ $key ] ) ? trim( sanitize_text_field( $input[ $key ] ) ) : '';
	}

	/**
	 * The message shown above the form for a status code ("" for no or unknown status).
	 *
	 * @param string $status Status from the query string.
	 * @return string
	 */
	private static function status_message( string $status ): string {
		if ( ! in_array( $status, self::STATUS_LIST, true ) ) {
			return '';
		}

		$messages = array(
			'sent'    => __( 'Thank you! Your message has been sent.', 'store-kit' ),
			'invalid' => __( 'Please check the form: enter your name, a valid email and a message of at least 10 characters.', 'store-kit' ),
			'expired' => __( 'The form has expired. Please try again.', 'store-kit' ),
			'failed'  => __( 'We could not send your message. Please try again later or contact us by phone.', 'store-kit' ),
		);
		$role     = 'sent' === $status ? 'status' : 'alert';

		return '<p class="storekit-form__message storekit-form__message--' . esc_attr( $status ) . '" role="' . esc_attr( $role ) . '">' . esc_html( $messages[ $status ] ) . '</p>';
	}
}
