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
	 * Hand the page the rules of each variation, so the fields follow the one picked.
	 *
	 * @since 1.0.1
	 * @param array                 $data      Variation data sent to the page.
	 * @param \WC_Product           $product   Variable product.
	 * @param \WC_Product_Variation $variation Variation described.
	 * @return array
	 */
	public function variation_rules( $data, $product, $variation ) {
		if ( ! Settings::is_bookable( $product->get_id() ) ) {
			return $data;
		}

		$data['abfw'] = array();

		foreach ( self::page_rules() as $key ) {
			$data['abfw'][ $key ] = Settings::get( $key, $product->get_id(), $variation->get_id() );
		}

		return $data;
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
		$min        = Dates::window_edge( 'first', $product_id )->format( 'Y-m-d' );
		$last       = Dates::window_edge( 'last', $product_id );
		$max        = $last ? $last->format( 'Y-m-d' ) : '';

		$style = sprintf(
			'--abfw-paper: %s; --abfw-accent: %s; --abfw-ink: %s;',
			$rules['background'],
			$rules['accent'],
			$rules['text']
		);

		$data = '';

		foreach ( self::page_rules() as $key ) {
			$data .= ' data-' . esc_attr( $key ) . '="' . esc_attr( isset( $rules[ $key ] ) ? (string) $rules[ $key ] : '' ) . '"';
		}

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Each rule is escaped as it is added.
		echo '<div class="abfw-booking" style="' . esc_attr( $style ) . '" data-price="' . esc_attr( (string) wc_get_price_to_display( $product ) ) . '"' . $data . '>';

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

		// Always printed, because a variation may ask for a departure its product does not.
		$this->field( 'abfw_end' . $suffix, __( 'Departure', 'abogo-booking' ), $this->posted( 'abfw_end' . $suffix ), $min, $max, 'two' !== $rules['dates'] );

		/**
		 * Fires after the date fields of a product, so an extension can ask for more.
		 *
		 * @since 1.1.0
		 * @param \WC_Product $product Product being booked.
		 * @param string      $suffix  End of each field name, which carries the product inside a group.
		 */
		do_action( 'abfw_date_fields', $product, $suffix );

		echo '</div>';
		echo '<p class="abfw-summary" aria-live="polite"></p>';

		/**
		 * Fires inside the date fields of a product, so an extension can add to them.
		 *
		 * @since 1.1.0
		 * @param \WC_Product $product Product being booked.
		 */
		do_action( 'abfw_form_fields', $product );

		if ( 'dropdown' === $rules['display'] ) {
			echo '</details>';
		}

		echo '</div>';
	}

	/**
	 * Print one date field.
	 *
	 * @since 1.0.0
	 * @param string $name   Field name.
	 * @param string $label  Visible label.
	 * @param string $value  Value to keep after a failed submission.
	 * @param string $min    Earliest date that can be picked.
	 * @param string $max    Latest date that can be picked.
	 * @param bool   $hidden Whether the field starts hidden.
	 */
	private function field( $name, $label, $value, $min, $max, $hidden = false ) {
		echo '<p class="abfw-field"' . ( $hidden ? ' hidden' : '' ) . '>';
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

	/**
	 * The rules the page follows as the customer picks, for the product and for each variation.
	 *
	 * @since 1.1.0
	 * @return array Rule names.
	 */
	private static function page_rules() {
		/**
		 * The rules handed to the product page, so an extension can add its own.
		 *
		 * @since 1.1.0
		 * @param array $keys Rule names.
		 */
		return apply_filters( 'abfw_page_rules', array( 'dates', 'mode', 'duration', 'min', 'max' ) );
	}
}
