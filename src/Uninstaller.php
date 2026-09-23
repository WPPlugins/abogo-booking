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
	 * Drop the plugin tables and options.
	 *
	 * @since 1.0.0
	 */
	public static function run() {
		global $wpdb;

		$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}abfw_bookings" ); // phpcs:ignore WordPress.DB
		$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}abfw_availability" ); // phpcs:ignore WordPress.DB

		delete_option( 'abfw_schema_version' );
	}
}
