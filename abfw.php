<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. It loads the Composer autoloader, registers the activation and
 * deactivation hooks, and boots the core plugin class.
 *
 * @link              https://wordpress.org/plugins/abogo-booking/
 * @since             1.0.0
 * @package           Abfw
 *
 * @wordpress-plugin
 * Plugin Name:       Abogo Booking for WooCommerce
 * Plugin URI:        https://wordpress.org/plugins/abogo-booking/
 * Description:       Sell dates instead of stock: turn any WooCommerce product into a bookable rental, with its own duration rules and its order e-mails.
 * Version:           1.0.0
 * Requires at least: 5.9
 * Requires PHP:      7.4
 * Author:            FLINIMI
 * Author URI:        https://profiles.wordpress.org/azouamauriac/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       abogo-booking
 * Domain Path:       /src/languages
 * Requires Plugins:  woocommerce
 * WC requires at least: 5.9
 * WC tested up to:   11.0
 */
// If this file is called directly, abort.
if ( !defined( 'WPINC' ) ) {
    die;
}
/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 */
define( 'ABFW_VERSION', '1.0.0' );
define( 'ABFW_FILE', __FILE__ );
define( 'ABFW_PATH', plugin_dir_path( __FILE__ ) );
define( 'ABFW_URL', plugin_dir_url( __FILE__ ) );
/**
 * Composer autoloader. Bail with an admin notice rather than white-screening when
 * dependencies were never installed (someone cloned the repository as is).
 */
if ( !file_exists( ABFW_PATH . 'vendor/autoload.php' ) ) {
    add_action( 'admin_notices', function () {
        echo '<div class="notice notice-error"><p>';
        echo esc_html__( 'Abogo Booking for WooCommerce: dependencies are missing. Please contact the plugin support at azouamauriac@gmail.com', 'abogo-booking' );
        echo '</p></div>';
    } );
    return;
}
require_once ABFW_PATH . 'vendor/autoload.php';
if ( !function_exists( 'abfw_fs' ) ) {
    /**
     * Single Freemius SDK instance for the plugin.
     *
     * @return Freemius
     */
    function abfw_fs() {
        global $abfw_fs;
        if ( !isset( $abfw_fs ) ) {
            require_once ABFW_PATH . 'vendor/freemius/wordpress-sdk/start.php';
            $abfw_fs = fs_dynamic_init( array(
                'id'               => '39866',
                'slug'             => 'abogo-booking',
                'type'             => 'plugin',
                'public_key'       => 'pk_d8706c2d16c12174f9b62e8d6a3a7',
                'is_premium'       => false,
                'has_addons'       => false,
                'has_paid_plans'   => false,
                'is_org_compliant' => true,
                'menu'             => array(
                    'slug' => 'abogo_booking',
                ),
                'is_live'          => true,
            ) );
        }
        return $abfw_fs;
    }

    abfw_fs();
    do_action( 'abfw_fs_loaded' );
    // Uninstall cleanup goes through Freemius: it walks every site of a network for us.
    if ( abfw_fs() ) {
        abfw_fs()->add_action( 'after_uninstall', array(\AdvancedBooking\Uninstaller::class, 'run') );
    }
}
register_activation_hook( __FILE__, array(\AdvancedBooking\Activator::class, 'activate') );
register_deactivation_hook( __FILE__, array(\AdvancedBooking\Deactivator::class, 'deactivate') );
/**
 * Declare HPOS and Cart/Checkout Blocks compatibility: bookings are stored in the
 * plugin's own tables and orders are never written to directly.
 */
add_action( 'before_woocommerce_init', function () {
    if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
    }
} );
/** Admin notice shown when the required WooCommerce plugin is inactive. */
function abfw_woocommerce_missing_notice() {
    echo '<div class="notice notice-error"><p>';
    echo esc_html__( 'Abogo Booking for WooCommerce requires WooCommerce to be installed and active.', 'abogo-booking' );
    echo '</p></div>';
}

/**
 * Bootstrap on plugins_loaded so the WooCommerce classes exist, and bail with a
 * notice rather than fatally erroring when WooCommerce is absent.
 */
function abfw_run() {
    if ( !class_exists( 'WooCommerce' ) ) {
        add_action( 'admin_notices', 'abfw_woocommerce_missing_notice' );
        return;
    }
    $plugin = new \AdvancedBooking\Plugin();
    $plugin->run();
}

add_action( 'plugins_loaded', 'abfw_run' );
/**
 * Add a "Settings" shortcut to the plugins list.
 *
 * @param array $links Existing action links.
 * @return array
 */
function abfw_plugin_action_links(  $links  ) {
    $settings_url = admin_url( 'admin.php?page=abogo_booking' );
    $settings_link = '<a href="' . esc_url( $settings_url ) . '">' . esc_html__( 'Settings', 'abogo-booking' ) . '</a>';
    array_unshift( $links, $settings_link );
    return $links;
}

add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'abfw_plugin_action_links' );