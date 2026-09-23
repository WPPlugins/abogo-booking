<?php

/**
 * Date fields shown on a bookable product page
 *
 * @link       #
 * @since      1.0.0
 *
 * @package    Abfw
 * @subpackage Abfw/Frontend
 */

namespace AdvancedBooking\Frontend;

use AdvancedBooking\Booking\Dates;
use AdvancedBooking\Settings;

/**
 * Puts the arrival and departure fields above the add to cart button.
 *
 * @since      1.0.0
 * @package    Abfw
 * @subpackage Abfw/Frontend
 */
class ProductForm {

	/**
	 * Print the fields for the product being viewed.
	 *
	 * @since 1.0.0
	 */
	public function render() {
		global $product;

		if ( ! $product || ! Settings::is_bookable( $product->get_id() ) ) {
			return;
		}

		$this->fields_for( $product );
	}

	/**
	 * Print the fields of every bookable product inside a group.
	 *
	 * @since 1.0.0
	 */
	public function render_grouped() {
		global $product;

		if ( ! $product || ! $product->is_type( 'grouped' ) ) {
			return;
		}

		foreach ( $product->get_children() as $child_id ) {
			if ( ! Settings::is_bookable( $child_id ) ) {
				continue;
			}

			$child = wc_get_product( $child_id );

			if ( $child ) {
				$this->fields_for( $child, true );
			}
		}
	}

	/**
	 * Print one set of fields.
	 *
	 * @since 1.0.0
	 * @param \WC_Product $product Product being booked.
	 * @param bool        $named   Whether the fields carry the product identifier,
	 *                             which a group of products needs.
	 */
	private function fields_for( $product, $named = false ) {
		$product_id = $product->get_id();
		$rules      = Settings::for_product( $product_id );
		$suffix     = $named ? '_' . $product_id : '';
		$today      = Dates::today();
		$min        = $today->modify( '+' . (int) $rules['first'] . ' days' )->format( 'Y-m-d' );
		$max        = $rules['last'] > 0 ? $today->modify( '+' . (int) $rules['last'] . ' days' )->format( 'Y-m-d' ) : '';

		$style = sprintf(
			'--abfw-paper: %s; --abfw-accent: %s; --abfw-ink: %s;',
			$rules['background'],
			$rules['accent'],
			$rules['text']
		);

		echo '<div class="abfw-booking" style="' . esc_attr( $style ) . '" data-price="' . esc_attr( (string) wc_get_price_to_display( $product ) ) . '" data-mode="' . esc_attr( $rules['mode'] ) . '">';

		if ( 'dropdown' === $rules['display'] ) {
			echo '<details class="abfw-dropdown"><summary>' . esc_html__( 'Choose your dates', 'abogo-booking' ) . '</summary>';
		}

		if ( $named ) {
			echo '<p class="abfw-for">' . esc_html( $product->get_name() ) . '</p>';
		}

		echo '<div class="abfw-fields">';

		$this->field(
			'abfw_start' . $suffix,
			'two' === $rules['dates'] ? __( 'Arrival', 'abogo-booking' ) : __( 'Date', 'abogo-booking' ),
			$this->posted( 'abfw_start' . $suffix ),
			$min,
			$max
		);

		if ( 'two' === $rules['dates'] ) {
			$this->field( 'abfw_end' . $suffix, __( 'Departure', 'abogo-booking' ), $this->posted( 'abfw_end' . $suffix ), $min, $max );
		}

		echo '</div>';
		echo '<p class="abfw-summary" aria-live="polite"></p>';

		if ( 'dropdown' === $rules['display'] ) {
			echo '</details>';
		}

		echo '</div>';
	}

	/**
	 * Print one date field.
	 *
	 * @since 1.0.0
	 * @param string $name  Field name.
	 * @param string $label Visible label.
	 * @param string $value Value to keep after a failed submission.
	 * @param string $min   Earliest date that can be picked.
	 * @param string $max   Latest date that can be picked.
	 */
	private function field( $name, $label, $value, $min, $max ) {
		echo '<p class="abfw-field">';
		echo '<label for="' . esc_attr( $name ) . '">' . esc_html( $label ) . '</label>';
		echo '<input type="date" id="' . esc_attr( $name ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '" min="' . esc_attr( $min ) . '"';

		if ( $max ) {
			echo ' max="' . esc_attr( $max ) . '"';
		}

		echo '>';
		echo '</p>';
	}

	/**
	 * What the customer had typed before a refusal sent them back.
	 *
	 * @since 1.0.0
	 * @param string $name Field name.
	 * @return string
	 */
	private function posted( $name ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return isset( $_REQUEST[ $name ] ) ? sanitize_text_field( wp_unslash( $_REQUEST[ $name ] ) ) : '';
	}
}
