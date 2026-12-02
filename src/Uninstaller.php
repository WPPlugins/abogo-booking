<?php

/**
 * Fired when the plugin is removed from the site
 *
 * @link       #
 * @since      1.0.0
 *
 * @package    Abfw
 * @subpackage Abfw/includes
 */

namespace AdvancedBooking;

/**
 * Removes everything the plugin stored on the site.
 *
 * @since      1.0.0
 * @package    Abfw
 * @subpackage Abfw/includes
 */
class Uninstaller {

	/**
	 * Drop the plugin tables, options and product rules, when the shop asked for it.
	 *
	 * @since 1.0.0
	 */
	public static function run() {
		global $wpdb;

		// Nothing is lost by default, so a plugin deleted by mistake comes back as it was.
		if ( 'yes' !== Settings::get( 'remove_data' ) ) {
			return;
		}

		$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}abfw_bookings" ); // phpcs:ignore WordPress.DB
		$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}abfw_availability" ); // phpcs:ignore WordPress.DB
		$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}abfw_booking_customers" ); // phpcs:ignore WordPress.DB
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE %s", $wpdb->esc_like( Settings::META_PREFIX ) . '%' ) ); // phpcs:ignore WordPress.DB

		delete_option( 'abfw_schema_version' );
		delete_option( 'abfw_customers_schema_version' );
		delete_option( Settings::OPTION );
		delete_option( 'woocommerce_abfw_booking_reminder_settings' );

		foreach ( Admin\Notices::OPTIONS as $option ) {
			delete_option( $option );
		}
	}
}
