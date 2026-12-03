<?php
/**
 * Site-wide store settings (contacts, footer text, social links) on a Secure Custom Fields options page.
 *
 * @package StoreKit
 */

namespace StoreKit;

defined( 'ABSPATH' ) || exit;

/**
 * Registers the settings page and reads its values for the theme.
 */
class Settings {

	public const PAGE_SLUG = 'storekit-settings';
	public const PREFIX    = 'storekit_';

	/**
	 * Hooks the registration. The options page needs Secure Custom Fields (or ACF); without it the
	 * theme falls back to its defaults.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_action( 'acf/init', array( self::class, 'register' ) );
	}

	/**
	 * Registers the options page and its field group in code (no database field groups).
	 *
	 * @return void
	 */
	public static function register(): void {
		if ( ! function_exists( 'acf_add_options_page' ) || ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_options_page(
			array(
				'page_title' => __( 'Store settings', 'store-kit' ),
				'menu_title' => __( 'Store settings', 'store-kit' ),
				'menu_slug'  => self::PAGE_SLUG,
				'capability' => 'manage_options',
				'icon_url'   => 'dashicons-store',
				'position'   => 58,
				'redirect'   => false,
			)
		);

		acf_add_local_field_group(
			array(
				'key'      => 'group_storekit_settings',
				'title'    => __( 'Store settings', 'store-kit' ),
				'fields'   => self::fields(),
				'location' => array(
					array(
						array(
							'param'    => 'options_page',
							'operator' => '==',
							'value'    => self::PAGE_SLUG,
						),
					),
				),
			)
		);
	}

	/**
	 * Field definitions: name (without prefix) => label and SCF type.
	 *
	 * @return array<int, array<string, string>>
	 */
	public static function fields(): array {
		$definitions = array(
			'footer_about' => array( __( 'Footer text', 'store-kit' ), 'textarea' ),
			'phone'        => array( __( 'Phone', 'store-kit' ), 'text' ),
			'email'        => array( __( 'Email', 'store-kit' ), 'email' ),
			'address'      => array( __( 'Address', 'store-kit' ), 'text' ),
			'instagram'    => array( __( 'Instagram URL', 'store-kit' ), 'url' ),
			'facebook'     => array( __( 'Facebook URL', 'store-kit' ), 'url' ),
		);

		$fields = array();
		foreach ( $definitions as $name => $definition ) {
			$fields[] = array(
				'key'   => 'field_storekit_' . $name,
				'label' => $definition[0],
				'name'  => self::PREFIX . $name,
				'type'  => $definition[1],
			);
		}

		return $fields;
	}

	/**
	 * Reads one setting.
	 *
	 * @param string $name     Setting name without the prefix, e.g. "phone".
	 * @param string $fallback Returned when SCF is missing or the value is empty.
	 * @return string
	 */
	public static function get( string $name, string $fallback = '' ): string {
		if ( ! function_exists( 'get_field' ) ) {
			return $fallback;
		}

		$value = get_field( self::PREFIX . $name, 'option' );

		return is_string( $value ) && '' !== $value ? $value : $fallback;
	}
}
