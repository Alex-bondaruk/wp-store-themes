<?php
/**
 * Back-to-top button: a round control in the bottom corner of long pages.
 *
 * @package StoreKit
 */

namespace StoreKit;

defined( 'ABSPATH' ) || exit;

/**
 * Prints the hidden button and loads the script that shows it after two screens of scroll (spec 0024).
 */
class BackToTop {

	public const THEME_SUPPORT = 'storekit-back-to-top';

	public const HANDLE = 'storekit-back-to-top';

	/**
	 * Registers the loader and the button.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue' ) );
		add_action( 'wp_footer', array( self::class, 'print_button' ) );
	}

	/**
	 * Whether the page gets the button. The cart and checkout are short, and a fixed button near the totals could
	 * cover the pay button on a phone.
	 *
	 * @return bool
	 */
	public static function applies(): bool {
		if ( ! current_theme_supports( self::THEME_SUPPORT ) ) {
			return false;
		}
		if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() ) ) {
			return false;
		}
		return ! is_admin();
	}

	/**
	 * Enqueues the script with its label.
	 *
	 * @return void
	 */
	public static function enqueue(): void {
		if ( ! self::applies() ) {
			return;
		}
		wp_enqueue_script(
			self::HANDLE,
			plugins_url( 'assets/js/back-to-top.js', dirname( __DIR__ ) . '/store-kit.php' ),
			array(),
			VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}

	/**
	 * Prints the button, hidden until the script shows it. Without JavaScript it stays hidden.
	 *
	 * @return void
	 */
	public static function print_button(): void {
		if ( ! self::applies() ) {
			return;
		}
		?>
		<button type="button" class="storekit-top" hidden data-storekit-top aria-label="<?php esc_attr_e( 'Back to top', 'store-kit' ); ?>">
			<svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="24" height="24"><path fill="currentColor" d="M12 5l-7 7 1.4 1.4L11 8.8V20h2V8.8l4.6 4.6L19 12z"/></svg>
		</button>
		<?php
	}
}
