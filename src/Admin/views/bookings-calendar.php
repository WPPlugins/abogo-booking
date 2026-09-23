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
 * @var bool               $moved Whether a booking was just moved by hand.
 * @var DateTimeImmutable  $first First day of the month.
 * @var DateTimeImmutable  $last  Last day of the month.
 */

defined( 'ABSPATH' ) || exit;

$abfw_labels   = \AdvancedBooking\Booking\Statuses::labels();
$abfw_previous = $first->modify( '-1 month' )->format( 'Y-m' );
$abfw_next     = $first->modify( '+1 month' )->format( 'Y-m' );
$abfw_link     = admin_url( 'admin.php?page=abogo_booking&view=calendar&month=' );

// The grid always starts on a Monday, so the month is preceded by empty cells.
$abfw_offset = ( (int) $first->format( 'N' ) ) - 1;
$abfw_total  = (int) $last->format( 'j' );

?>
<div class="wrap abfw-wrap">

	<h1><?php esc_html_e( 'Bookings', 'abogo-booking' ); ?></h1>

	<nav class="nav-tab-wrapper">
		<?php foreach ( $views as $abfw_key => $abfw_label ) : ?>
			<a class="nav-tab <?php echo $view === $abfw_key ? 'nav-tab-active' : ''; ?>"
				href="<?php echo esc_url( admin_url( 'admin.php?page=abogo_booking&view=' . $abfw_key ) ); ?>">
				<?php echo esc_html( $abfw_label ); ?>
			</a>
		<?php endforeach; ?>
	</nav>

	<?php if ( $moved ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Booking moved.', 'abogo-booking' ); ?></p></div>
	<?php endif; ?>

	<div class="abfw-month-bar">
		<a class="button" href="<?php echo esc_url( $abfw_link . $abfw_previous ); ?>">&lsaquo;</a>
		<strong class="abfw-month-name"><?php echo esc_html( date_i18n( 'F Y', $first->getTimestamp() ) ); ?></strong>
		<a class="button" href="<?php echo esc_url( $abfw_link . $abfw_next ); ?>">&rsaquo;</a>
		<a class="button" href="<?php echo esc_url( $abfw_link . gmdate( 'Y-m' ) ); ?>"><?php esc_html_e( 'This month', 'abogo-booking' ); ?></a>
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
					<?php $abfw_product = wc_get_product( $abfw_booking->product_id ); ?>
					<a class="abfw-chip abfw-chip-<?php echo esc_attr( $abfw_booking->status ); ?>"
						href="<?php echo esc_url( admin_url( 'post.php?post=' . (int) $abfw_booking->order_id . '&action=edit' ) ); ?>"
						title="<?php echo esc_attr( $abfw_labels[ $abfw_booking->status ] ); ?>">
						<?php echo esc_html( $abfw_product ? $abfw_product->get_name() : __( 'Booking', 'abogo-booking' ) ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endfor; ?>
	</div>
</div>
