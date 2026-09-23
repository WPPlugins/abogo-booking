<?php

/**
 * Define the internationalization functionality
 *
 * @link       #
 * @since      1.0.0
 *
 * @package    Abfw
 * @subpackage Abfw/includes
 */

namespace AdvancedBooking;

/**
 * Loads and defines the internationalization files for this plugin.
 *
 * @since      1.0.0
 * @package    Abfw
 * @subpackage Abfw/includes
 */
class I18n {

	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {

		// __FILE__ is src/I18n.php, so a single dirname points to the plugin's
		// src/ folder where the /languages directory lives. WordPress only looks for
		// translations shipped inside the plugin when told where they are.
		// phpcs:ignore PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound
		load_plugin_textdomain(
			'abogo-booking',
			false,
			dirname( plugin_basename( __FILE__ ) ) . '/languages/'
		);
	}
}
