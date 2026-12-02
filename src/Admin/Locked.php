<?php

/**
 * The paid features, shown locked to the shops whose plan does not open them
 *
 * @link       #
 * @since      1.1.0
 *
 * @package    Abfw
 * @subpackage Abfw/Admin
 */

namespace AdvancedBooking\Admin;

use function AdvancedBooking\Support\is_premium;

/**
 * Shows each paid feature where the shop owner would use it, greyed out with
 * the badge of the plan that opens it, one line on what it does and a button
 * to start the trial or to upgrade. Only on the plugin's own screens, never as
 * a popup.
 *
 * @since      1.1.0
 * @package    Abfw
 * @subpackage Abfw/Admin
 */
class Locked {

	/**
	 * Online checkout of the plugin, for those who cannot open the plans page.
	 */
	const CHECKOUT_URL = 'https://checkout.freemius.com/plugin/39866/';

	/**
	 * The plan that opens the features released first.
	 */
	const PERSONAL = 'personal';

	/**
	 * The plan that opens every feature.
	 */
	const PROFESSIONAL = 'professional';

	/**
	 * Add the paid tabs to the settings screen, locked.
	 *
	 * @since 1.1.0
	 * @param array $locked Locked tabs, by key.
	 * @return array
	 */
	public function settings_tabs( $locked ) {
		$locked['availability'] = array(
			'title'    => __( 'Availability', 'abogo-booking' ),
			'features' => self::personal(
				array(
					__( 'Bookings per date', 'abogo-booking' ) => __( 'Never sell the same dates twice: set how many customers can book the same date.', 'abogo-booking' ),
					__( 'Departure day', 'abogo-booking' )     => __( 'Free the departure day of a stay for the next arrival.', 'abogo-booking' ),
					__( 'Closed dates', 'abogo-booking' )      => __( 'Close a day of the week, a date or a period, once or every year.', 'abogo-booking' ),
				)
			) + self::professional( 'availability' ),
		);
		$locked['prices']       = array(
			'title'    => __( 'Prices', 'abogo-booking' ),
			'features' => self::personal(
				array(
					__( 'Prices by date', 'abogo-booking' )   => __( 'Charge a weekend rate or a season, or raise or lower the price on some days.', 'abogo-booking' ),
					__( 'Prices by length', 'abogo-booking' ) => __( 'Give a discount or add a surcharge for bookings of a given length.', 'abogo-booking' ),
				)
			) + self::professional( 'prices' ),
		);
		$locked['filter']       = array(
			'title'    => __( 'Shop filter', 'abogo-booking' ),
			'features' => self::personal(
				array(
					__( 'Date filter', 'abogo-booking' ) => __( 'Customers pick their dates on the shop and see only the products free on them.', 'abogo-booking' ),
				)
			),
		);

		return $locked;
	}

	/**
	 * Print the Professional features of a settings tab the shop can open, locked, under its own settings.
	 *
	 * @since 1.1.0
	 * @param string $tab Tab being shown.
	 */
	public function settings_tab( $tab ) {
		$features = self::professional( $tab );

		if ( ! $features ) {
			return;
		}

		echo '<div class="abfw-locked"><table class="form-table" role="presentation">';
		self::rows( $features );
		echo '</table>';
		self::button();
		echo '</div>';
	}

	/**
	 * Print the locked features of a settings tab, each with the badge of its plan.
	 *
	 * @since 1.1.0
	 * @param array $features Line and plan of each feature, by name.
	 */
	public static function rows( array $features ) {
		foreach ( $features as $name => $feature ) {
			printf(
				'<tr><th scope="row">%s %s</th><td><p class="description">%s</p></td></tr>',
				esc_html( $name ),
				self::badge( $feature['plan'] ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static markup.
				esc_html( $feature['line'] )
			);
		}
	}

	/**
	 * Print the paid buttons of the bookings screen, locked.
	 *
	 * @since 1.1.0
	 */
	public function bookings_actions() {
		$actions = is_premium() ? array() : self::personal(
			array(
				__( 'Add booking', 'abogo-booking' ) => __( 'Enter a booking taken by telephone or on another platform.', 'abogo-booking' ),
				__( 'Import', 'abogo-booking' )      => __( 'Load bookings from a CSV file.', 'abogo-booking' ),
				__( 'Export CSV', 'abogo-booking' )  => __( 'Download the bookings the list shows, as a CSV file.', 'abogo-booking' ),
			)
		);

		foreach ( $actions + self::professional( 'bookings' ) as $label => $action ) {
			printf(
				'<a href="%s" class="page-title-action abfw-locked-action" title="%s">%s %s</a>',
				esc_url( self::url() ),
				esc_attr( $action['line'] ),
				esc_html( $label ),
				self::badge( $action['plan'] ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static markup.
			);
		}
	}

	/**
	 * Print the paid rules of a product, locked, at the end of its Booking tab.
	 *
	 * @since 1.1.0
	 */
	public function product_panel() {
		echo '<div class="abfw-locked-product">';

		if ( ! is_premium() ) {
			echo '<p class="abfw-locked-line"><strong>' . esc_html__( 'Bookings per date, closed dates, prices by date and by length', 'abogo-booking' ) . '</strong> ' . self::badge() . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static markup.
		}

		echo '<p class="abfw-locked-line"><strong>' . esc_html__( 'People, resources, deposits, a fixed cost, bookings on request, cancellations and holiday rental calendars', 'abogo-booking' ) . '</strong> ' . self::badge( self::PROFESSIONAL ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static markup.
		echo '<p class="abfw-locked-line">' . ( is_premium() ? esc_html__( 'Ask how many people come, let customers choose a room or a kayak, and take a deposit.', 'abogo-booking' ) : esc_html__( 'Give this product its own limits, closed dates and prices.', 'abogo-booking' ) ) . '</p>';
		self::button();
		echo '</div>';
	}

	/**
	 * The small badge naming the plan a feature needs.
	 *
	 * @since 1.1.0
	 * @param string $plan Either PERSONAL or PROFESSIONAL.
	 * @return string
	 */
	public static function badge( $plan = self::PERSONAL ) {
		$name = self::PROFESSIONAL === $plan ? __( 'Professional', 'abogo-booking' ) : __( 'Personal', 'abogo-booking' );

		return '<span class="abfw-pro-badge abfw-plan-' . esc_attr( $plan ) . '">' . esc_html( $name ) . '</span>';
	}

	/**
	 * Print the button that starts the trial, opens the plans once the trial was used, or upgrades a Personal shop.
	 *
	 * @since 1.1.0
	 */
	public static function button() {
		if ( is_premium() ) {
			$label = __( 'Upgrade to Professional', 'abogo-booking' );
		} else {
			$label = '' === self::trial_url() ? __( 'Upgrade to Pro', 'abogo-booking' ) : __( 'Start the 14-day free trial', 'abogo-booking' );
		}

		printf( '<a href="%s" class="button button-primary abfw-trial-button">%s</a>', esc_url( self::url() ), esc_html( $label ) );
	}

	/**
	 * Where the trial starts, or the plans when it was already used.
	 *
	 * @since 1.1.0
	 * @return string
	 */
	public static function url() {
		$trial = self::trial_url();

		if ( '' !== $trial ) {
			return $trial;
		}

		return self::can_open_plans_page() ? \abfw_fs()->get_upgrade_url() : self::CHECKOUT_URL;
	}

	/**
	 * Where the free trial starts, or nothing once it was used or Pro is active.
	 *
	 * @since 1.1.0
	 * @return string
	 */
	public static function trial_url() {
		$licensing = function_exists( 'abfw_fs' ) ? \abfw_fs() : null;

		if ( ! $licensing || is_premium() || $licensing->is_trial_utilized() ) {
			return '';
		}

		return self::can_open_plans_page() ? $licensing->get_trial_url() : add_query_arg( 'trial', 'free', self::CHECKOUT_URL );
	}

	/**
	 * The offer shown wherever the trial is proposed.
	 *
	 * @since 1.1.0
	 * @return string
	 */
	public static function trial_offer() {
		return __( 'Try Pro free for 14 days, no card needed', 'abogo-booking' );
	}

	/**
	 * The features only the Professional plan opens, by the screen they would be used on.
	 *
	 * @since 1.1.0
	 * @param string $screen Settings tab, or bookings for the bookings screen.
	 * @return array Line and plan of each feature, by name.
	 */
	private static function professional( $screen ) {
		$features = array(
			'general'      => array(
				__( 'Hours, minutes, weeks and months', 'abogo-booking' ) => __( 'Charge by the minute, the hour, the week or the month, with opening hours, the time the first block of the day begins, and the first and last dates counted in weeks or months.', 'abogo-booking' ),
				__( 'Length chosen by the customer', 'abogo-booking' )    => __( 'The customer picks the first date and how long to book, or one fixed block.', 'abogo-booking' ),
				__( 'Time zones', 'abogo-booking' )                       => __( 'Show the times in the shop\'s time zone or in the customer\'s.', 'abogo-booking' ),
			),
			'availability' => array(
				__( 'Free time after each booking', 'abogo-booking' ) => __( 'Keep some time free before the next booking, such as a day to clean a holiday home.', 'abogo-booking' ),
				__( 'Bookings start on', 'abogo-booking' )            => __( 'Let customers arrive on some days of the week only, such as Saturday for a holiday home.', 'abogo-booking' ),
				__( 'Availability rules', 'abogo-booking' )           => __( 'Open dates other rules close, with a priority, close every date by default, close a whole month, a week or hours of the day, and choose which days of a booking are checked.', 'abogo-booking' ),
				__( 'Places left', 'abogo-booking' )                  => __( 'Show on the calendar how many places are left on each date.', 'abogo-booking' ),
			),
			'prices'       => array(
				__( 'Prices by number of people', 'abogo-booking' )  => __( 'Give a discount or add a surcharge for groups of a given size.', 'abogo-booking' ),
				__( 'More ways to change a price', 'abogo-booking' ) => __( 'Add, take off, multiply, divide or replace the price on some dates or for some lengths.', 'abogo-booking' ),
			),
			'life'         => array(
				__( 'Bookings on request', 'abogo-booking' )   => __( 'Accept each booking before the customer pays.', 'abogo-booking' ),
				__( 'Reminder e-mail', 'abogo-booking' )       => __( 'E-mail the customer a few days before the booking starts.', 'abogo-booking' ),
				__( 'Bookings in My account', 'abogo-booking' ) => __( 'Customers find their bookings in their account, and can cancel them up to a deadline.', 'abogo-booking' ),
				__( 'Move a paid booking', 'abogo-booking' )   => __( 'Move a paid booking to other dates from its order.', 'abogo-booking' ),
			),
			'bookings'     => array(
				__( 'Calendar by product', 'abogo-booking' ) => __( 'Show the calendar of one product or one resource only.', 'abogo-booking' ),
			),
		);

		return isset( $features[ $screen ] ) ? self::plan( $features[ $screen ], self::PROFESSIONAL ) : array();
	}

	/**
	 * Features the Personal plan opens, in the shape the locked screens read.
	 *
	 * @since 1.1.0
	 * @param array $features Line of each feature, by name.
	 * @return array
	 */
	private static function personal( array $features ) {
		return self::plan( $features, self::PERSONAL );
	}

	/**
	 * Features with the plan that opens them.
	 *
	 * @since 1.1.0
	 * @param array  $features Line of each feature, by name.
	 * @param string $plan     Plan that opens them.
	 * @return array
	 */
	private static function plan( array $features, $plan ) {
		return array_map(
			function ( $line ) use ( $plan ) {
				return array(
					'line' => $line,
					'plan' => $plan,
				);
			},
			$features
		);
	}

	/**
	 * Before the store answers the data-sharing question, and for shop managers,
	 * the plans page inside the admin is refused, so the online checkout is used.
	 *
	 * @since 1.1.0
	 * @return bool
	 */
	private static function can_open_plans_page() {
		return function_exists( 'abfw_fs' ) && \abfw_fs() && current_user_can( 'manage_options' ) && ! \abfw_fs()->is_activation_mode();
	}
}
