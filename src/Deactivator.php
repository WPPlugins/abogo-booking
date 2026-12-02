<?php

/**
 * Fired during plugin deactivation
 *
 * @link       #
 * @since      1.0.0
 *
 * @package    Abfw
 * @subpackage Abfw/includes
 */

namespace AdvancedBooking;

/**
 * Fired during plugin deactivation.
 *
 * @since      1.0.0
 * @package    Abfw
 * @subpackage Abfw/includes
 */
class Deactivator {

	/**
	 * Stop the scheduled work; customer data is kept until uninstall.
	 *
	 * @since    1.0.0
	 */
	public static function deactivate() {
		wp_clear_scheduled_hook( 'abfw_send_reminders' );
		wp_clear_scheduled_hook( Activator::STATUS_EVENT );
		wp_clear_scheduled_hook( 'abfw_read_calendars' );
	}
}
