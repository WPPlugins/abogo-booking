<?php

/**
 * Fired during plugin activation
 *
 * @link       #
 * @since      1.0.0
 *
 * @package    Abfw
 * @subpackage Abfw/includes
 */

namespace AdvancedBooking;

/**
 * Fired during plugin activation.
 *
 * @since      1.0.0
 * @package    Abfw
 * @subpackage Abfw/includes
 */
class Activator {

	/**
	 * Daily event walking the bookings along their steps.
	 */
	const STATUS_EVENT = 'abfw_move_bookings_along';

	/**
	 * Prepare the site for the plugin.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
		Installer::create_tables();
		self::schedule_status_sweep();
	}

	/**
	 * Make sure the daily walk is booked, on activation and on later loads.
	 *
	 * @since 1.0.0
	 */
	public static function schedule_status_sweep() {
		if ( wp_next_scheduled( self::STATUS_EVENT ) ) {
			return;
		}

		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', self::STATUS_EVENT );
	}
}
