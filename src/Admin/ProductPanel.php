<?php

/**
 * Booking rules of a single product
 *
 * @link       #
 * @since      1.0.0
 *
 * @package    Abfw
 * @subpackage Abfw/Admin
 */

namespace AdvancedBooking\Admin;

use AdvancedBooking\Settings;

/**
 * Adds the Booking panel to the product data box, and saves what it holds.
 *
 * @since      1.0.0
 * @package    Abfw
 * @subpackage Abfw/Admin
 */
class ProductPanel {

	/**
	 * Add the Booking tab to the product data box.
	 *
	 * @since 1.0.0
	 * @param array $tabs Tabs already registered.
	 * @return array
	 */
	public function add_tab( $tabs ) {
		$tabs['abfw'] = array(
			'label'    => __( 'Booking', 'abogo-booking' ),
			'target'   => 'abfw_product_data',
			'class'    => array(),
			'priority' => 65,
		);

		return $tabs;
	}

	/**
	 * Print the panel.
	 *
	 * @since 1.0.0
	 */
	public function render_panel() {
		global $post;

		$product_id = $post ? (int) $post->ID : 0;

		echo '<div id="abfw_product_data" class="panel woocommerce_options_panel hidden">';

		woocommerce_wp_checkbox(
			array(
				'id'          => '_abfw_bookable',
				'label'       => __( 'Sold by date', 'abogo-booking' ),
				'description' => __( 'Customers pick their dates on the product page.', 'abogo-booking' ),
				'value'       => Settings::is_bookable( $product_id ) ? 'yes' : 'no',
			)
		);

		woocommerce_wp_select(
			array(
				'id'          => '_abfw_dates',
				'label'       => __( 'Dates to choose', 'abogo-booking' ),
				'options'     => array(
					''    => __( 'Same as the shop', 'abogo-booking' ),
					'one' => __( 'One date', 'abogo-booking' ),
					'two' => __( 'Arrival and departure', 'abogo-booking' ),
				),
				'value'       => get_post_meta( $product_id, '_abfw_dates', true ),
			)
		);

		woocommerce_wp_select(
			array(
				'id'      => '_abfw_mode',
				'label'   => __( 'Charged by', 'abogo-booking' ),
				'options' => array(
					''       => __( 'Same as the shop', 'abogo-booking' ),
					'nights' => __( 'Night', 'abogo-booking' ),
					'days'   => __( 'Day', 'abogo-booking' ),
				),
				'value'   => get_post_meta( $product_id, '_abfw_mode', true ),
			)
		);

		$this->number_field( '_abfw_duration', __( 'Block length', 'abogo-booking' ), __( 'Number of nights or days sold as one block.', 'abogo-booking' ), $product_id );
		$this->number_field( '_abfw_min', __( 'Minimum blocks', 'abogo-booking' ), __( 'Leave empty to follow the shop, 0 for no minimum.', 'abogo-booking' ), $product_id );
		$this->number_field( '_abfw_max', __( 'Maximum blocks', 'abogo-booking' ), __( 'Leave empty to follow the shop, 0 for no maximum.', 'abogo-booking' ), $product_id );
		$this->number_field( '_abfw_first', __( 'Opens in', 'abogo-booking' ), __( 'Days between today and the first date a customer may pick.', 'abogo-booking' ), $product_id );
		$this->number_field( '_abfw_last', __( 'Closes after', 'abogo-booking' ), __( 'Days between today and the last date a customer may pick.', 'abogo-booking' ), $product_id );

		echo '</div>';
	}

	/**
	 * Save the panel.
	 *
	 * @since 1.0.0
	 * @param int $product_id Product being saved.
	 */
	public function save( $product_id ) {
		// WooCommerce checked the nonce of the product screen before firing this.
		// phpcs:disable WordPress.Security.NonceVerification.Missing
		update_post_meta( $product_id, '_abfw_bookable', isset( $_POST['_abfw_bookable'] ) ? 'yes' : 'no' );

		foreach ( array( '_abfw_dates', '_abfw_mode' ) as $key ) {
			$value = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
			update_post_meta( $product_id, $key, $value );
		}

		foreach ( array( '_abfw_duration', '_abfw_min', '_abfw_max', '_abfw_first', '_abfw_last' ) as $key ) {
			$raw   = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
			$value = '' === $raw ? '' : max( 0, (int) $raw );
			update_post_meta( $product_id, $key, $value );
		}
		// phpcs:enable WordPress.Security.NonceVerification.Missing
	}

	/**
	 * Print one whole-number field that falls back to the shop when left empty.
	 *
	 * @since 1.0.0
	 * @param string $id          Meta key.
	 * @param string $label       Visible label.
	 * @param string $description Help text.
	 * @param int    $product_id  Product being edited.
	 */
	private function number_field( $id, $label, $description, $product_id ) {
		woocommerce_wp_text_input(
			array(
				'id'                => $id,
				'label'             => $label,
				'description'       => $description,
				'desc_tip'          => true,
				'type'              => 'number',
				'placeholder'       => __( 'Same as the shop', 'abogo-booking' ),
				'custom_attributes' => array( 'min' => '0', 'step' => '1' ),
				'value'             => get_post_meta( $product_id, $id, true ),
			)
		);
	}
}
