<?php
/**
 * Admin: a month of bookings, day by day.
 *
 * @package    Abfw
 * @subpackage Abfw/Admin
 *
 * @var array              $views Views of the screen.
 * @var string             $view  View being shown.
 * @var array              $days  Bookings of the month, keyed by day.
 * @var bool|WP_Error       $moved Whether a booking was just moved by hand, or why it could not be.
 * @var DateTimeImmutable  $first First day of the month.
 * @var DateTimeImmutable  $last  Last day of the month.
 * @var array              $filters What the calendar is narrowed to, as the address carries it.
 */

defined( 'ABSPATH' ) || exit;

$abfw_labels   = \AdvancedBooking\Booking\Statuses::labels();
$abfw_previous = $first->modify( '-1 month' )->format( 'Y-m' );
$abfw_next     = $first->modify( '+1 month' )->format( 'Y-m' );
$abfw_month    = $first->format( 'Y-m' );
$abfw_calendar = admin_url( 'admin.php?page=abogo_booking&view=calendar' );

// Moving to another month keeps what the calendar is narrowed to.
$abfw_link = add_query_arg( $filters, $abfw_calendar ) . '&month=';

// The grid always starts on a Monday, so the month is preceded by empty cells.
$abfw_offset = ( (int) $first->format( 'N' ) ) - 1;
$abfw_total  = (int) $last->format( 'j' );

?>
<div class="wrap abfw-wrap">

	<h1 class="wp-heading-inline"><?php esc_html_e( 'Bookings', 'abogo-booking' ); ?></h1>

	<?php
	/** This action is documented in src/Admin/views/bookings.php */
	do_action( 'abfw_bookings_actions', array() );
	?>
	<hr class="wp-header-end">

	<nav class="nav-tab-wrapper">
		<?php foreach ( $views as $abfw_key => $abfw_label ) : ?>
			<a class="nav-tab <?php echo $view === $abfw_key ? 'nav-tab-active' : ''; ?>"
				href="<?php echo esc_url( admin_url( 'admin.php?page=abogo_booking&view=' . $abfw_key ) ); ?>">
				<?php echo esc_html( $abfw_label ); ?>
			</a>
		<?php endforeach; ?>
	</nav>

	<?php if ( is_wp_error( $moved ) ) : ?>
		<div class="notice notice-error is-dismissible"><p><?php echo esc_html( $moved->get_error_message() ); ?></p></div>
	<?php elseif ( $moved ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Booking moved.', 'abogo-booking' ); ?></p></div>
	<?php endif; ?>

	<div class="abfw-month-bar">
		<a class="button" href="<?php echo esc_url( $abfw_link . $abfw_previous ); ?>">&lsaquo;</a>
		<strong class="abfw-month-name"><?php echo esc_html( wp_date( 'F Y', $first->getTimestamp() ) ); ?></strong>
		<a class="button" href="<?php echo esc_url( $abfw_link . $abfw_next ); ?>">&rsaquo;</a>
		<a class="button" href="<?php echo esc_url( $abfw_link . gmdate( 'Y-m' ) ); ?>"><?php esc_html_e( 'This month', 'abogo-booking' ); ?></a>

		<?php if ( has_action( 'abfw_calendar_filter_fields' ) ) : ?>
			<form method="get" class="abfw-calendar-filter">
				<input type="hidden" name="page" value="abogo_booking">
				<input type="hidden" name="view" value="calendar">
				<input type="hidden" name="month" value="<?php echo esc_attr( $abfw_month ); ?>">
				<?php
				/**
				 * Print the fields the calendar can be narrowed by.
				 *
				 * @since 1.1.0
				 * @param array $filters What the calendar is narrowed to.
				 */
				do_action( 'abfw_calendar_filter_fields', $filters );
				?>
				<?php submit_button( __( 'Filter', 'abogo-booking' ), 'secondary', '', false ); ?>
				<?php if ( $filters ) : ?>
					<a class="button" href="<?php echo esc_url( add_query_arg( 'month', $abfw_month, $abfw_calendar ) ); ?>"><?php esc_html_e( 'Clear filter', 'abogo-booking' ); ?></a>
				<?php endif; ?>
			</form>
		<?php endif; ?>
	</div>

	<div class="abfw-month">
		<?php
		$abfw_names = array(
			__( 'Monday', 'abogo-booking' ),
			__( 'Tuesday', 'abogo-booking' ),
			__( 'Wednesday', 'abogo-booking' ),
			__( 'Thursday', 'abogo-booking' ),
			__( 'Friday', 'abogo-booking' ),
			__( 'Saturday', 'abogo-booking' ),
			__( 'Sunday', 'abogo-booking' ),
		);
		?>
		<?php foreach ( $abfw_names as $abfw_name ) : ?>
			<div class="abfw-month-head"><?php echo esc_html( $abfw_name ); ?></div>
		<?php endforeach; ?>

		<?php for ( $abfw_blank = 0; $abfw_blank < $abfw_offset; $abfw_blank++ ) : ?>
			<div class="abfw-day is-empty"></div>
		<?php endfor; ?>

		<?php for ( $abfw_number = 1; $abfw_number <= $abfw_total; $abfw_number++ ) : ?>
			<?php
			$abfw_day   = $first->modify( '+' . ( $abfw_number - 1 ) . ' days' );
			$abfw_key   = $abfw_day->format( 'Y-m-d' );
			$abfw_today = gmdate( 'Y-m-d' ) === $abfw_key;
			$abfw_list  = isset( $days[ $abfw_key ] ) ? $days[ $abfw_key ] : array();
			?>
			<div class="abfw-day <?php echo $abfw_today ? 'is-today' : ''; ?>">
				<span class="abfw-day-number"><?php echo esc_html( (string) $abfw_number ); ?></span>

				<?php foreach ( $abfw_list as $abfw_booking ) : ?>
					<?php
					$abfw_product = wc_get_product( $abfw_booking->product_id );

					/**
					 * Where a booking of the calendar leads, its order by default.
					 *
					 * @since 1.1.0
					 * @param string $url     Address of the order, empty for a booking without one.
					 * @param object $booking Booking row.
					 */
					$abfw_url = apply_filters( 'abfw_booking_url', $abfw_booking->order_id ? admin_url( 'post.php?post=' . (int) $abfw_booking->order_id . '&action=edit' ) : '', $abfw_booking );
					?>
					<a class="abfw-chip abfw-chip-<?php echo esc_attr( $abfw_booking->status ); ?>"
						href="<?php echo esc_url( $abfw_url ); ?>"
						title="<?php echo esc_attr( $abfw_labels[ $abfw_booking->status ] ); ?>">
						<?php
						/**
						 * What a booking of the calendar is called, the name of its product by default.
						 *
						 * @since 1.1.0
						 * @param string $label   Name of the product booked.
						 * @param object $booking Booking row.
						 */
						echo esc_html( apply_filters( 'abfw_booking_label', $abfw_product ? $abfw_product->get_name() : __( 'Booking', 'abogo-booking' ), $abfw_booking ) );
						?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endfor; ?>
	</div>
</div>
