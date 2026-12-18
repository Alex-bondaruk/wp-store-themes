<?php
/**
 * Removes what Store Kit stored when the plugin is deleted from the Plugins screen.
 *
 * Removed: the saved wishlists of signed-in customers and the plugin's cached data (transients).
 * Kept on purpose: the contact details entered on the settings page, so a reinstall does not lose them.
 * Those values belong to the settings page of Secure Custom Fields and are removed with its data.
 *
 * @package StoreKit
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

global $wpdb;

// The meta key of the wishlist (StoreKit\Wishlist::META_KEY), for every user at once.
delete_metadata( 'user', 0, 'storekit_wishlist', '', true );

// Transients of the suggestions, the filter terms and the contact form rate limit, and their timeouts.
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$wpdb->query(
	$wpdb->prepare(
		"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
		$wpdb->esc_like( '_transient_storekit_' ) . '%',
		$wpdb->esc_like( '_transient_timeout_storekit_' ) . '%'
	)
);
