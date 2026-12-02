<?php
/**
 * Admin: the list of bookings.
 *
 * @package    Abfw
 * @subpackage Abfw/Admin
 *
 * @var array  $bookings  Rows to show.
 * @var int    $total     How many rows match the filter.
 * @var int    $page      Current page.
 * @var int    $per_page  Rows per page.
 * @var string $status    Status being filtered on.
 * @var string $arrival   Arrival date being filtered on.
 * @var string $departure Departure date being filtered on.
 * @var array  $filters   Every filter the list is narrowed to.
 * @var array  $views     Views of the screen.
 * @var string $view      View being shown.
 * @var bool|WP_Error $moved Whether a booking was just moved by hand, or why it could not be.
 */

defined( 'ABSPATH' ) || exit;

$abfw_labels = \AdvancedBooking\Booking\Statuses::labels();
$abfw_format = get_option( 'date_format' );

// Changing the status or the page keeps the dates, and the product, being filtered on.
$abfw_base = add_query_arg(
	array_filter(
		array(
			'arrival'   => $arrival,
			'departure' => $departure,
			'product'   => empty( $filters['product_id'] ) ? 0 : (int) $filters['product_id'],
		)
	),
	admin_url( 'admin.php?page=abogo_booking' )
);

?>
<div class="wrap abfw-wrap">

	<h1 class="wp-heading-inline"><?php esc_html_e( 'Bookings', 'abogo-booking' ); ?></h1>

	<?php
	/**
	 * Print buttons beside the title of the bookings screen.
	 *
	 * @since 1.1.0
	 * @param array $filters What the list is narrowed to, empty on the calendar.
	 */
	do_action( 'abfw_bookings_actions', $filters );
	?>
	<hr class="wp-header-end">

	<nav class="nav-tab-wrapper">
		<?php foreach ( $views as $abfw_view_key => $abfw_view_label ) : ?>
			<a class="nav-tab <?php echo $view === $abfw_view_key ? 'nav-tab-active' : ''; ?>"
				href="<?php echo esc_url( admin_url( 'admin.php?page=abogo_booking&view=' . $abfw_view_key ) ); ?>">
				<?php echo esc_html( $abfw_view_label ); ?>
			</a>
		<?php endforeach; ?>
	</nav>

	<?php if ( is_wp_error( $moved ) ) : ?>
		<div class="notice notice-error is-dismissible"><p><?php echo esc_html( $moved->get_error_message() ); ?></p></div>
	<?php elseif ( $moved ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Booking moved.', 'abogo-booking' ); ?></p></div>
	<?php endif; ?>

	<ul class="subsubsub">
		<li>
			<a href="<?php echo esc_url( $abfw_base ); ?>" class="<?php echo '' === $status ? 'current' : ''; ?>">
				<?php esc_html_e( 'All', 'abogo-booking' ); ?>
			</a>
		</li>
		<?php foreach ( $abfw_labels as $abfw_key => $abfw_label ) : ?>
			<li> |
				<a href="<?php echo esc_url( add_query_arg( 'status', $abfw_key, $abfw_base ) ); ?>" class="<?php echo $status === $abfw_key ? 'current' : ''; ?>">
					<?php echo esc_html( $abfw_label ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>

	<div class="tablenav top">
		<form method="get" class="alignleft actions">
			<input type="hidden" name="page" value="abogo_booking">
			<?php if ( $status ) : ?>
				<input type="hidden" name="status" value="<?php echo esc_attr( $status ); ?>">
			<?php endif; ?>
			<label><?php esc_html_e( 'Arrival', 'abogo-booking' ); ?> <input type="date" name="arrival" value="<?php echo esc_attr( $arrival ); ?>"></label>
			<label><?php esc_html_e( 'Departure', 'abogo-booking' ); ?> <input type="date" name="departure" value="<?php echo esc_attr( $departure ); ?>"></label>
			<?php
			/**
			 * Print more fields in the filter of the bookings list.
			 *
			 * @since 1.1.0
			 * @param array $filters What the list is narrowed to.
			 */
			do_action( 'abfw_bookings_filter_fields', $filters );
			?>
			<?php submit_button( __( 'Filter', 'abogo-booking' ), 'secondary', '', false ); ?>
			<?php if ( $arrival || $departure || ! empty( $filters['product_id'] ) ) : ?>
				<a class="button" href="<?php echo esc_url( add_query_arg( array_filter( array( 'status' => $status ) ), admin_url( 'admin.php?page=abogo_booking' ) ) ); ?>"><?php esc_html_e( 'Clear filter', 'abogo-booking' ); ?></a>
			<?php endif; ?>
		</form>
	</div>

	<table class="wp-list-table widefat fixed striped">
		<thead>
			<tr>
				<th style="width:210px;"><?php esc_html_e( 'Status', 'abogo-booking' ); ?></th>
				<th style="width:90px;"><?php esc_html_e( 'Order', 'abogo-booking' ); ?></th>
				<th><?php esc_html_e( 'Product', 'abogo-booking' ); ?></th>
				<th style="width:220px;"><?php esc_html_e( 'Dates', 'abogo-booking' ); ?></th>
				<th style="width:110px;"><?php esc_html_e( 'Length', 'abogo-booking' ); ?></th>
				<th style="width:80px;"><?php esc_html_e( 'Quantity', 'abogo-booking' ); ?></th>
			</tr>
		</thead>
		<tbody>
		<?php if ( ! $bookings ) : ?>
			<tr><td colspan="6"><?php esc_html_e( 'No booking yet.', 'abogo-booking' ); ?></td></tr>
		<?php endif; ?>

		<?php foreach ( $bookings as $abfw_booking ) : ?>
			<?php $abfw_product = wc_get_product( $abfw_booking->product_id ); ?>
			<tr>
				<td>
					<form method="post" class="abfw-move">
						<?php wp_nonce_field( 'abfw_move_booking', 'abfw_move_nonce' ); ?>
						<input type="hidden" name="booking_id" value="<?php echo esc_attr( (string) $abfw_booking->id ); ?>">
						<select name="booking_status">
							<?php foreach ( $abfw_labels as $abfw_key => $abfw_label ) : ?>
								<option value="<?php echo esc_attr( $abfw_key ); ?>" <?php selected( $abfw_booking->status, $abfw_key ); ?>><?php echo esc_html( $abfw_label ); ?></option>
							<?php endforeach; ?>
						</select>
						<button type="submit" class="button button-small"><?php esc_html_e( 'Move', 'abogo-booking' ); ?></button>
					</form>
				</td>
				<td>
					<?php if ( $abfw_booking->order_id ) : ?>
						<a href="<?php echo esc_url( admin_url( 'post.php?post=' . (int) $abfw_booking->order_id . '&action=edit' ) ); ?>">#<?php echo esc_html( (string) $abfw_booking->order_id ); ?></a>
					<?php else : ?>
						<?php
						/**
						 * Print where a booking taken without an order comes from.
						 *
						 * @since 1.1.0
						 * @param object $booking Booking row.
						 */
						do_action( 'abfw_booking_without_order', $abfw_booking );
						?>
					<?php endif; ?>
				</td>
				<td><?php echo esc_html( $abfw_product ? $abfw_product->get_name() : '' ); ?></td>
				<td>
					<?php
					$abfw_end = $abfw_booking->start_time
						/* translators: 1: start time, 2: end time. */
						? sprintf( __( '%1$s to %2$s', 'abogo-booking' ), substr( $abfw_booking->start_time, 0, 5 ), substr( $abfw_booking->end_time, 0, 5 ) )
						: date_i18n( $abfw_format, strtotime( $abfw_booking->end_date ) );

					echo esc_html( date_i18n( $abfw_format, strtotime( $abfw_booking->start_date ) ) . ( $abfw_booking->start_time ? ', ' : ' → ' ) . $abfw_end );
					?>
				</td>
				<td><?php echo esc_html( number_format_i18n( $abfw_booking->units ) ); ?></td>
				<td><?php echo esc_html( number_format_i18n( $abfw_booking->quantity ) ); ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>

	<?php if ( $total > $per_page ) : ?>
		<div class="tablenav"><div class="tablenav-pages">
			<?php
			echo wp_kses_post(
				paginate_links(
					array(
						'base'    => add_query_arg( array_filter( array( 'status' => $status ) ), $abfw_base ) . '&paged=%#%',
						'format'  => '',
						'current' => $page,
						'total'   => (int) ceil( $total / $per_page ),
					)
				)
			);
			?>
		</div></div>
	<?php endif; ?>
</div>
