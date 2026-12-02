<?php

/**
 * Reading, counting and checking booking dates
 *
 * @link       #
 * @since      1.0.0
 *
 * @package    Abfw
 * @subpackage Abfw/Booking
 */

namespace AdvancedBooking\Booking;

use AdvancedBooking\Settings;
use DateTimeImmutable;
use DateTimeZone;

/**
 * Turns what a customer picked into a length, and says whether it is allowed.
 *
 * @since      1.0.0
 * @package    Abfw
 * @subpackage Abfw/Booking
 */
class Dates {

	/**
	 * Most nights or days one stay can last, two years, even when a product sets no
	 * longest booking: a mistyped departure can never become a stay of centuries.
	 */
	const LONGEST = 730;

	/**
	 * Read a date coming from a form, keeping only a plain calendar day.
	 *
	 * @since 1.0.0
	 * @param string $raw Date as typed or posted.
	 * @return DateTimeImmutable|null
	 */
	public static function parse( $raw ) {
		$raw = trim( (string) $raw );

		if ( '' === $raw || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $raw ) ) {
			return null;
		}

		$date = DateTimeImmutable::createFromFormat( '!Y-m-d', $raw, self::timezone() );

		return $date instanceof DateTimeImmutable ? $date : null;
	}

	/**
	 * Today, in the time zone of the shop.
	 *
	 * @since 1.0.0
	 * @return DateTimeImmutable
	 */
	public static function today() {
		return new DateTimeImmutable( 'today', self::timezone() );
	}

	/**
	 * The first or the last date open to booking, null when the last one has no limit.
	 *
	 * @since 1.1.0
	 * @param string $key          Either first or last.
	 * @param int    $product_id   Product being booked, 0 for the shop.
	 * @param int    $variation_id Variation being booked, when there is one.
	 * @return DateTimeImmutable|null
	 */
	public static function window_edge( $key, $product_id = 0, $variation_id = 0 ) {
		$count = (int) Settings::get( $key, $product_id, $variation_id );

		if ( 'last' === $key && 0 === $count ) {
			return null;
		}

		return self::ahead( self::today(), $count, Settings::window_unit( $key, $product_id, $variation_id ) );
	}

	/**
	 * A day some days, weeks or months after another.
	 *
	 * @since 1.1.0
	 * @param DateTimeImmutable $from  Day counted from.
	 * @param int               $count How many units.
	 * @param string            $unit  Days, weeks or months.
	 * @return DateTimeImmutable
	 */
	public static function ahead( DateTimeImmutable $from, $count, $unit ) {
		if ( 'months' === $unit ) {
			// A month after the 31st of January is the last day of February, never in March.
			$month = $from->modify( 'first day of +' . (int) $count . ' months' );

			return $month->setDate( (int) $month->format( 'Y' ), (int) $month->format( 'n' ), min( (int) $from->format( 'j' ), (int) $month->format( 't' ) ) );
		}

		return $from->modify( '+' . ( 'weeks' === $unit ? 7 * $count : (int) $count ) . ' days' );
	}

	/**
	 * How many days or nights a stay covers.
	 *
	 * Nights count the gaps between the days, so five days is four nights.
	 *
	 * @since 1.0.0
	 * @param DateTimeImmutable $start      First day.
	 * @param DateTimeImmutable $end        Last day.
	 * @param string            $mode       Either days or nights.
	 * @return int
	 */
	public static function units( DateTimeImmutable $start, DateTimeImmutable $end, $mode ) {
		$nights = (int) $start->diff( $end )->format( '%a' );

		return 'days' === $mode ? $nights + 1 : $nights;
	}

	/**
	 * Check a pair of dates against the rules of a product.
	 *
	 * @since 1.0.0
	 * @param string $raw_start    Start date as posted.
	 * @param string $raw_end      End date as posted, empty when one date is asked for.
	 * @param int    $product_id   Product being booked.
	 * @param int    $variation_id Variation being booked, when there is one.
	 * @param array  $times        Start and end times as posted, when the product asks for them.
	 * @return array|\WP_Error Booking data on success.
	 */
	public static function validate( $raw_start, $raw_end, $product_id, $variation_id = 0, array $times = array() ) {
		$own = self::read_elsewhere( $raw_start, $raw_end, $product_id, $variation_id, $times, true );

		if ( null !== $own ) {
			return $own;
		}

		$mode     = Settings::get( 'mode', $product_id, $variation_id );
		$two      = 'two' === Settings::get( 'dates', $product_id, $variation_id );
		$duration = max( 1, (int) Settings::get( 'duration', $product_id, $variation_id ) );
		$start    = self::parse( $raw_start );

		if ( ! $start ) {
			return new \WP_Error( 'abfw_no_start', __( 'Please choose a date.', 'abogo-booking' ) );
		}

		$end = $two ? self::parse( $raw_end ) : self::end_of_single_date( $start, $mode );

		/**
		 * The last day of the stay, for a way of choosing the dates an extension adds.
		 *
		 * @since 1.1.0
		 * @param DateTimeImmutable|null|\WP_Error $end          Last day so far, or why there is none.
		 * @param DateTimeImmutable                $start        First day.
		 * @param int                              $product_id   Product being booked.
		 * @param int                              $variation_id Variation being booked, when there is one.
		 */
		$end = apply_filters( 'abfw_booking_end', $end, $start, $product_id, $variation_id );

		if ( is_wp_error( $end ) ) {
			return $end;
		}

		if ( ! $end ) {
			return new \WP_Error( 'abfw_no_end', __( 'Please choose an end date.', 'abogo-booking' ) );
		}

		if ( $end < $start ) {
			return new \WP_Error( 'abfw_reversed', __( 'The end date cannot come before the start date.', 'abogo-booking' ) );
		}

		$window = self::check_window( $start, $product_id, $variation_id );

		if ( is_wp_error( $window ) ) {
			return $window;
		}

		$units = self::units( $start, $end, $mode );

		if ( $units < 1 ) {
			return new \WP_Error( 'abfw_too_short', __( 'Please choose at least one night.', 'abogo-booking' ) );
		}

		$length = self::check_length( $units, $duration, $product_id, $variation_id );

		if ( is_wp_error( $length ) ) {
			return $length;
		}

		return array(
			'start' => $start->format( 'Y-m-d' ),
			'end'   => $end->format( 'Y-m-d' ),
			'units' => $units,
			'mode'  => $mode,
		);
	}

	/**
	 * Read dates the shop sets by hand: only dates that cannot exist, or a stay
	 * longer than any can be, are refused, never the product's own rules.
	 *
	 * @since 1.0.1
	 * @param string $raw_start    Start date as posted.
	 * @param string $raw_end      End date as posted, empty when one date is asked for.
	 * @param int    $product_id   Product booked.
	 * @param int    $variation_id Variation booked, when there is one.
	 * @param array  $times        Start and end times, when the product is booked by the time of day.
	 * @return array|null Booking data, null when the dates cannot exist.
	 */
	public static function possible( $raw_start, $raw_end, $product_id, $variation_id = 0, array $times = array() ) {
		$own = self::read_elsewhere( $raw_start, $raw_end, $product_id, $variation_id, $times, false );

		if ( null !== $own ) {
			return is_wp_error( $own ) ? null : $own;
		}

		$mode  = Settings::get( 'mode', $product_id, $variation_id );
		$start = self::parse( $raw_start );

		if ( ! $start ) {
			return null;
		}

		// Only a product booked on one date has no end of its own to read.
		$end = 'one' === Settings::get( 'dates', $product_id, $variation_id ) ? self::end_of_single_date( $start, $mode ) : self::parse( $raw_end );

		$units = $end ? self::units( $start, $end, $mode ) : 0;

		if ( ! $end || $end < $start || $units < 1 || $units > self::LONGEST ) {
			return null;
		}

		return array(
			'start' => $start->format( 'Y-m-d' ),
			'end'   => $end->format( 'Y-m-d' ),
			'units' => $units,
			'mode'  => $mode,
		);
	}

	/**
	 * Whether the start date falls inside the period open to booking.
	 *
	 * @since 1.0.0
	 * @param DateTimeImmutable $start        Chosen start.
	 * @param int               $product_id   Product being booked.
	 * @param int               $variation_id Variation being booked, when there is one.
	 * @return true|\WP_Error
	 */
	public static function check_window( DateTimeImmutable $start, $product_id, $variation_id = 0 ) {
		$first = self::window_edge( 'first', $product_id, $variation_id );
		$last  = self::window_edge( 'last', $product_id, $variation_id );

		if ( $start < $first ) {
			return new \WP_Error(
				'abfw_too_soon',
				sprintf(
					/* translators: %s: a date. */
					__( 'The earliest date that can be booked is %s.', 'abogo-booking' ),
					date_i18n( get_option( 'date_format' ), strtotime( $first->format( 'Y-m-d' ) ) )
				)
			);
		}

		if ( $last && $start > $last ) {
			return new \WP_Error( 'abfw_too_far', __( 'This date is too far ahead to be booked.', 'abogo-booking' ) );
		}

		return true;
	}

	/**
	 * Whether the length fits the block size, the allowed minimum and maximum, and
	 * the longest stay any product can take.
	 *
	 * @since 1.0.0
	 * @param int $units        Nights or days chosen.
	 * @param int $duration     Size of one block.
	 * @param int $product_id   Product being booked.
	 * @param int $variation_id Variation being booked, when there is one.
	 * @param int $longest      Most units any booking can take.
	 * @return true|\WP_Error
	 */
	public static function check_length( $units, $duration, $product_id, $variation_id = 0, $longest = self::LONGEST ) {
		if ( $units > $longest ) {
			return new \WP_Error(
				'abfw_too_long',
				sprintf(
					/* translators: %s: number of blocks. */
					__( 'Please book no more than %s.', 'abogo-booking' ),
					number_format_i18n( $longest )
				)
			);
		}

		if ( $units % $duration !== 0 ) {
			return new \WP_Error(
				'abfw_bad_block',
				sprintf(
					/* translators: %s: number of days or nights. */
					__( 'Bookings are taken in blocks of %s.', 'abogo-booking' ),
					number_format_i18n( $duration )
				)
			);
		}

		$blocks = (int) ( $units / $duration );
		$min    = (int) Settings::get( 'min', $product_id, $variation_id );
		$max    = (int) Settings::get( 'max', $product_id, $variation_id );

		if ( $min > 0 && $blocks < $min ) {
			return new \WP_Error(
				'abfw_too_short_block',
				sprintf(
					/* translators: %s: number of blocks. */
					__( 'Please book at least %s.', 'abogo-booking' ),
					number_format_i18n( $min * $duration )
				)
			);
		}

		if ( $max > 0 && $blocks > $max ) {
			return new \WP_Error(
				'abfw_too_long',
				sprintf(
					/* translators: %s: number of blocks. */
					__( 'Please book no more than %s.', 'abogo-booking' ),
					number_format_i18n( $max * $duration )
				)
			);
		}

		return true;
	}

	/**
	 * A booking an extension counts its own way, such as by the hour, null to leave it here.
	 *
	 * @since 1.1.0
	 * @param string $raw_start    Start date as posted.
	 * @param string $raw_end      End date as posted.
	 * @param int    $product_id   Product booked.
	 * @param int    $variation_id Variation booked, when there is one.
	 * @param array  $times        Start and end times as posted.
	 * @param bool   $strict       Whether the product's own rules apply, as for a customer.
	 * @return array|\WP_Error|null
	 */
	private static function read_elsewhere( $raw_start, $raw_end, $product_id, $variation_id, array $times, $strict ) {
		/**
		 * A booking read by an extension, null to leave it to the plugin.
		 *
		 * @since 1.1.0
		 * @param array|\WP_Error|null $own          Null so far.
		 * @param string               $raw_start    Start date as posted.
		 * @param string               $raw_end      End date as posted.
		 * @param int                  $product_id   Product booked.
		 * @param int                  $variation_id Variation booked, when there is one.
		 * @param array                $times        Start and end times as posted.
		 * @param bool                 $strict       Whether the product's own rules apply, as for a customer.
		 */
		return apply_filters( 'abfw_read_dates', null, $raw_start, $raw_end, $product_id, $variation_id, $times, $strict );
	}

	/**
	 * Where a booking of a single date ends: a night runs into the next day.
	 *
	 * @since 1.0.1
	 * @param DateTimeImmutable $start Chosen date.
	 * @param string            $mode  Either days or nights.
	 * @return DateTimeImmutable
	 */
	private static function end_of_single_date( DateTimeImmutable $start, $mode ) {
		return $start->modify( 'nights' === $mode ? '+1 day' : '+0 day' );
	}

	/**
	 * Time zone of the shop, so a date never shifts by one day.
	 *
	 * @since 1.0.0
	 * @return DateTimeZone
	 */
	private static function timezone() {
		return function_exists( 'wp_timezone' ) ? wp_timezone() : new DateTimeZone( 'UTC' );
	}
}
