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
				'label'       => __( 'Bookable', 'abogo-booking' ),
				'description' => __( 'Customers choose their dates before adding this product to the cart.', 'abogo-booking' ),
				'desc_tip'    => true,
				'value'       => Settings::is_bookable( $product_id ) ? 'yes' : 'no',
			)
		);

		woocommerce_wp_select(
			array(
				'id'      => '_abfw_dates',
				'label'   => __( 'Dates to choose', 'abogo-booking' ),
				'options' => array( '' => __( 'Same as global settings', 'abogo-booking' ) ) + Settings::dates_options(),
				'value'   => get_post_meta( $product_id, '_abfw_dates', true ),
			)
		);

		woocommerce_wp_select(
			array(
				'id'      => '_abfw_mode',
				'label'   => __( 'Charged by', 'abogo-booking' ),
				'options' => array( '' => __( 'Same as global settings', 'abogo-booking' ) ) + Settings::modes(),
				'value'   => get_post_meta( $product_id, '_abfw_mode', true ),
			)
		);

		$this->number_field( '_abfw_duration', __( 'Booking duration', 'abogo-booking' ), __( 'Nights or days booked together, for example 7 for a week.', 'abogo-booking' ), $product_id );
		$this->number_field( '_abfw_min', __( 'Minimum duration', 'abogo-booking' ), __( 'Fewest booking durations a customer can take. 0 for no minimum.', 'abogo-booking' ), $product_id );
		$this->number_field( '_abfw_max', __( 'Maximum duration', 'abogo-booking' ), __( 'Most booking durations a customer can take. 0 for no maximum.', 'abogo-booking' ), $product_id );
		$this->window_field( 'first', __( 'First available date', 'abogo-booking' ), __( 'Counted from today. 0 for today.', 'abogo-booking' ), $product_id );
		$this->window_field( 'last', __( 'Last available date', 'abogo-booking' ), __( 'Counted from today. 0 for no limit.', 'abogo-booking' ), $product_id );

		/**
		 * Fires at the end of the Booking tab of a product, so an extension can add its rules.
		 *
		 * @since 1.1.0
		 * @param int $product_id Product being edited.
		 */
		do_action( 'abfw_product_panel', $product_id );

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
			$this->save_choice( $product_id, $key, $value );
		}

		foreach ( array( '_abfw_duration', '_abfw_min', '_abfw_max', '_abfw_first', '_abfw_last' ) as $key ) {
			$raw   = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
			$value = '' === $raw ? '' : max( 0, (int) $raw );
			update_post_meta( $product_id, $key, $value );
		}

		foreach ( array( '_abfw_first_unit', '_abfw_last_unit' ) as $key ) {
			$this->save_choice( $product_id, $key, isset( $_POST[ $key ] ) ? sanitize_key( wp_unslash( $_POST[ $key ] ) ) : '' );
		}
		// phpcs:enable WordPress.Security.NonceVerification.Missing
	}

	/**
	 * Print what the first or the last available date is counted in: a choice once
	 * there is more than one unit, the word alone otherwise.
	 *
	 * @since 1.1.0
	 * @param string $name  Field name.
	 * @param string $value Unit chosen.
	 * @param string $data  Name the settings preview reads it by, empty for none.
	 */
	public static function unit_choice( $name, $value, $data = '' ) {
		$units = Settings::window_units();

		if ( 1 === count( $units ) ) {
			echo '<span class="abfw-unit">' . esc_html( (string) reset( $units ) ) . '</span>';

			return;
		}

		echo '<select name="' . esc_attr( $name ) . '" class="abfw-window-unit" aria-label="' . esc_attr__( 'Counted in', 'abogo-booking' ) . '"' . ( $data ? ' data-abfw="' . esc_attr( $data ) . '"' : '' ) . '>';

		foreach ( $units as $unit => $word ) {
			echo '<option value="' . esc_attr( $unit ) . '"' . selected( $value, $unit, false ) . '>' . esc_html( $word ) . '</option>';
		}

		echo '</select>';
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
				'description'       => $description . ' ' . __( 'Leave empty to use global settings.', 'abogo-booking' ),
				'desc_tip'          => true,
				'type'              => 'number',
				'placeholder'       => __( 'Same as global settings', 'abogo-booking' ),
				'custom_attributes' => array( 'min' => '0', 'step' => '1' ),
				'value'             => get_post_meta( $product_id, $id, true ),
			)
		);
	}

	/**
	 * Print the first or the last available date, with the unit it is counted in.
	 *
	 * @since 1.1.0
	 * @param string $key         Either first or last.
	 * @param string $label       Visible label.
	 * @param string $description Help text.
	 * @param int    $product_id  Product being edited.
	 */
	private function window_field( $key, $label, $description, $product_id ) {
		$id = Settings::META_PREFIX . $key;

		echo '<p class="form-field abfw-window-field ' . esc_attr( $id ) . '_field">';
		echo '<label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label>';
		echo '<input type="number" class="short" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" min="0" step="1"';
		echo ' placeholder="' . esc_attr__( 'Same as global settings', 'abogo-booking' ) . '" value="' . esc_attr( (string) get_post_meta( $product_id, $id, true ) ) . '">';
		// An empty number follows the shop, so the unit shown is the shop's until the product sets its own.
		self::unit_choice( $id . '_unit', Settings::window_unit( $key, $product_id ) );
		echo wc_help_tip( $description . ' ' . __( 'Leave empty to use global settings.', 'abogo-booking' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WooCommerce.
		echo '</p>';
	}

	/**
	 * Save a choice of the panel, keeping one the plan cannot offer while the screen sends nothing in its place.
	 *
	 * @since 1.1.0
	 * @param int    $product_id Product being saved.
	 * @param string $key        Meta key.
	 * @param string $value      Value posted.
	 */
	private function save_choice( $product_id, $key, $value ) {
		if ( '' === $value && Settings::unread( substr( $key, strlen( Settings::META_PREFIX ) ), get_post_meta( $product_id, $key, true ) ) ) {
			return;
		}

		update_post_meta( $product_id, $key, $value );
	}
}
