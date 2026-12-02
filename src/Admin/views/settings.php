<?php
/**
 * Admin: the booking rules of the shop, beside a preview of their effect.
 *
 * @package    Abfw
 * @subpackage Abfw/Admin
 *
 * @var array  $rules Current rules.
 * @var array  $tabs  Tabs of the screen.
 * @var array  $locked Tabs of the paid version, shown locked.
 * @var string $tab   Tab being shown.
 * @var bool   $saved Whether the screen was just saved.
 */

defined( 'ABSPATH' ) || exit;

$abfw_steps = array(
	'set_start'      => __( 'Arriving', 'abogo-booking' ),
	'set_processing' => __( 'Out now', 'abogo-booking' ),
	'set_end'        => __( 'Just back', 'abogo-booking' ),
	'set_completed'  => __( 'Completed', 'abogo-booking' ),
);

?>
<div class="wrap abfw-wrap">

	<h1><?php esc_html_e( 'Booking settings', 'abogo-booking' ); ?></h1>
	<p class="abfw-lede"><?php esc_html_e( 'What a booking is on this shop. Any product can follow its own rules instead.', 'abogo-booking' ); ?></p>

	<nav class="nav-tab-wrapper">
		<?php foreach ( $tabs as $abfw_key => $abfw_label ) : ?>
			<a class="nav-tab <?php echo $tab === $abfw_key ? 'nav-tab-active' : ''; ?>"
				href="<?php echo esc_url( admin_url( 'admin.php?page=abogo_booking_settings&tab=' . $abfw_key ) ); ?>">
				<?php echo esc_html( $abfw_label ); ?>
				<?php echo isset( $locked[ $abfw_key ] ) ? \AdvancedBooking\Admin\Locked::badge() : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static markup. ?>
			</a>
		<?php endforeach; ?>
	</nav>

	<?php if ( $saved ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'abogo-booking' ); ?></p></div>
	<?php endif; ?>

	<?php if ( isset( $locked[ $tab ] ) ) : ?>
		<div class="abfw-locked">
			<table class="form-table" role="presentation">
				<?php \AdvancedBooking\Admin\Locked::rows( $locked[ $tab ]['features'] ); ?>
			</table>
			<?php \AdvancedBooking\Admin\Locked::button(); ?>
		</div>
	<?php else : ?>
	<div class="abfw-columns">

		<form method="post" class="abfw-settings-form">
			<?php wp_nonce_field( 'abfw_save_settings', 'abfw_settings_nonce' ); ?>
			<input type="hidden" name="abfw_tab" value="<?php echo esc_attr( $tab ); ?>">

			<?php if ( 'general' === $tab ) : ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Every product', 'abogo-booking' ); ?></th>
						<td class="abfw-switch-cell">
							<label>
								<input type="checkbox" name="all_bookable" value="yes" <?php checked( $rules['all_bookable'], 'yes' ); ?>>
								<?php esc_html_e( 'Every product is bookable', 'abogo-booking' ); ?>
							</label>
							<p class="description"><?php esc_html_e( 'Leave this off to switch booking on one product at a time.', 'abogo-booking' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="abfw_dates"><?php esc_html_e( 'Dates to choose', 'abogo-booking' ); ?></label></th>
						<td>
							<select id="abfw_dates" name="dates" data-abfw="dates">
								<?php foreach ( \AdvancedBooking\Settings::dates_options() as $abfw_key => $abfw_label ) : ?>
									<option value="<?php echo esc_attr( $abfw_key ); ?>" <?php selected( $rules['dates'], $abfw_key ); ?>><?php echo esc_html( $abfw_label ); ?></option>
								<?php endforeach; ?>
							</select>
							<p class="description"><?php esc_html_e( 'What the customer is asked for on the product page.', 'abogo-booking' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="abfw_mode"><?php esc_html_e( 'Charged by', 'abogo-booking' ); ?></label></th>
						<td>
							<select id="abfw_mode" name="mode" data-abfw="mode">
								<?php foreach ( \AdvancedBooking\Settings::modes() as $abfw_mode => $abfw_mode_name ) : ?>
									<option value="<?php echo esc_attr( $abfw_mode ); ?>" <?php selected( $rules['mode'], $abfw_mode ); ?>><?php echo esc_html( $abfw_mode_name ); ?></option>
								<?php endforeach; ?>
							</select>
							<p class="description"><?php esc_html_e( 'Five days is four nights.', 'abogo-booking' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="abfw_duration"><?php esc_html_e( 'Booking duration', 'abogo-booking' ); ?></label></th>
						<td>
							<input type="number" id="abfw_duration" name="duration" min="1" step="1" class="small-text"
								data-abfw="duration" value="<?php echo esc_attr( (string) $rules['duration'] ); ?>">
							<span class="abfw-unit" data-abfw="unit-word"></span>
							<p class="description"><?php esc_html_e( 'Nights or days booked together, for example 7 for a week.', 'abogo-booking' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="abfw_min"><?php esc_html_e( 'Minimum duration', 'abogo-booking' ); ?></label></th>
						<td>
							<input type="number" id="abfw_min" name="min" min="0" step="1" class="small-text"
								data-abfw="min" value="<?php echo esc_attr( (string) $rules['min'] ); ?>">
							<p class="description"><?php esc_html_e( 'Fewest booking durations a customer can take. 0 for no minimum.', 'abogo-booking' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="abfw_max"><?php esc_html_e( 'Maximum duration', 'abogo-booking' ); ?></label></th>
						<td>
							<input type="number" id="abfw_max" name="max" min="0" step="1" class="small-text"
								data-abfw="max" value="<?php echo esc_attr( (string) $rules['max'] ); ?>">
							<p class="description"><?php esc_html_e( 'Most booking durations a customer can take. 0 for no maximum.', 'abogo-booking' ); ?></p>
							<p class="abfw-error" data-abfw="range-error" hidden><?php esc_html_e( 'The minimum is longer than the maximum.', 'abogo-booking' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="abfw_first"><?php esc_html_e( 'First available date', 'abogo-booking' ); ?></label></th>
						<td>
							<input type="number" id="abfw_first" name="first" min="0" step="1" class="small-text"
								data-abfw="first" value="<?php echo esc_attr( (string) $rules['first'] ); ?>">
							<?php \AdvancedBooking\Admin\ProductPanel::unit_choice( 'first_unit', $rules['first_unit'], 'first_unit' ); ?>
							<p class="description"><?php esc_html_e( 'Counted from today. 0 for today.', 'abogo-booking' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="abfw_last"><?php esc_html_e( 'Last available date', 'abogo-booking' ); ?></label></th>
						<td>
							<input type="number" id="abfw_last" name="last" min="0" step="1" class="small-text"
								data-abfw="last" value="<?php echo esc_attr( (string) $rules['last'] ); ?>">
							<?php \AdvancedBooking\Admin\ProductPanel::unit_choice( 'last_unit', $rules['last_unit'], 'last_unit' ); ?>
							<p class="description"><?php esc_html_e( 'Counted from today. 0 for no limit.', 'abogo-booking' ); ?></p>
						</td>
					</tr>
				</table>
			<?php endif; ?>

			<?php if ( 'calendar' === $tab ) : ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="abfw_display"><?php esc_html_e( 'Show the dates', 'abogo-booking' ); ?></label></th>
						<td>
							<select id="abfw_display" name="display" data-abfw="display">
								<option value="open" <?php selected( $rules['display'], 'open' ); ?>><?php esc_html_e( 'Under the price', 'abogo-booking' ); ?></option>
								<option value="dropdown" <?php selected( $rules['display'], 'dropdown' ); ?>><?php esc_html_e( 'Behind a link', 'abogo-booking' ); ?></option>
							</select>
							<p class="description"><?php esc_html_e( 'Whether the fields are open as the page loads.', 'abogo-booking' ); ?></p>
						</td>
					</tr>
					<?php
					$abfw_colours = array(
						'background' => array( __( 'Paper', 'abogo-booking' ), __( 'Behind the dates on the product page.', 'abogo-booking' ) ),
						'accent'     => array( __( 'Chosen dates', 'abogo-booking' ), __( 'The block the customer selected.', 'abogo-booking' ) ),
						'text'       => array( __( 'Words', 'abogo-booking' ), __( 'Labels and numbers.', 'abogo-booking' ) ),
					);
					?>
					<?php foreach ( $abfw_colours as $abfw_key => $abfw_colour ) : ?>
						<tr>
							<th scope="row"><label for="abfw_<?php echo esc_attr( $abfw_key ); ?>"><?php echo esc_html( $abfw_colour[0] ); ?></label></th>
							<td>
								<input type="color" id="abfw_<?php echo esc_attr( $abfw_key ); ?>" name="<?php echo esc_attr( $abfw_key ); ?>"
									data-abfw="<?php echo esc_attr( $abfw_key ); ?>" value="<?php echo esc_attr( $rules[ $abfw_key ] ); ?>">
								<p class="description"><?php echo esc_html( $abfw_colour[1] ); ?></p>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
			<?php endif; ?>

			<?php if ( 'life' === $tab ) : ?>
				<table class="form-table" role="presentation">
					<?php foreach ( $abfw_steps as $abfw_key => $abfw_label ) : ?>
						<tr>
							<th scope="row"><label for="abfw_<?php echo esc_attr( $abfw_key ); ?>"><?php echo esc_html( $abfw_label ); ?></label></th>
							<td>
								<select id="abfw_<?php echo esc_attr( $abfw_key ); ?>" name="<?php echo esc_attr( $abfw_key ); ?>" data-abfw="<?php echo esc_attr( $abfw_key ); ?>">
									<option value="automatic" <?php selected( $rules[ $abfw_key ], 'automatic' ); ?>><?php esc_html_e( 'On its own', 'abogo-booking' ); ?></option>
									<option value="manual" <?php selected( $rules[ $abfw_key ], 'manual' ); ?>><?php esc_html_e( 'By hand', 'abogo-booking' ); ?></option>
								</select>

								<?php if ( 'set_start' === $abfw_key ) : ?>
									<span class="abfw-unit"><?php esc_html_e( 'from', 'abogo-booking' ); ?></span>
									<input type="number" name="keep_start" min="0" step="1" class="small-text"
										data-abfw="keep_start" value="<?php echo esc_attr( (string) $rules['keep_start'] ); ?>">
									<span class="abfw-unit"><?php esc_html_e( 'days before the arrival', 'abogo-booking' ); ?></span>
								<?php endif; ?>

								<?php if ( 'set_end' === $abfw_key ) : ?>
									<span class="abfw-unit"><?php esc_html_e( 'for', 'abogo-booking' ); ?></span>
									<input type="number" name="keep_end" min="0" step="1" class="small-text"
										data-abfw="keep_end" value="<?php echo esc_attr( (string) $rules['keep_end'] ); ?>">
									<span class="abfw-unit"><?php esc_html_e( 'days after the departure', 'abogo-booking' ); ?></span>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
			<?php endif; ?>

			<?php
			/**
			 * Fires inside the settings form, so a tab added by an extension can print its rules.
			 *
			 * @since 1.1.0
			 * @param string $tab   Tab being shown.
			 * @param array  $rules Current rules.
			 */
			do_action( 'abfw_settings_tab', $tab, $rules );
			?>

			<?php submit_button( __( 'Save changes', 'abogo-booking' ) ); ?>
		</form>

		<aside class="abfw-preview" data-abfw="preview">

			<?php if ( 'life' === $tab ) : ?>
				<div class="abfw-card">
					<div class="abfw-card-head"><?php esc_html_e( 'One booking, step by step', 'abogo-booking' ); ?></div>
					<div class="abfw-card-body abfw-steps" data-abfw="steps"></div>
				</div>
			<?php else : ?>
				<div class="abfw-card">
					<div class="abfw-card-head"><?php esc_html_e( 'What the customer sees', 'abogo-booking' ); ?></div>
					<div class="abfw-card-body abfw-paper" data-abfw="paper">
						<div class="abfw-product-name" data-abfw="words"><?php esc_html_e( 'Beach house, Cap Ferret', 'abogo-booking' ); ?></div>
						<div class="abfw-product-price" data-abfw="unit-price"></div>
						<div class="abfw-dates">
							<div class="abfw-date">
								<span class="abfw-date-label" data-abfw="start-label"></span>
								<input type="date" data-abfw="start" value="<?php echo esc_attr( gmdate( 'Y-m-d', strtotime( '+10 days' ) ) ); ?>">
							</div>
							<div class="abfw-date" data-abfw="end-field">
								<span class="abfw-date-label"><?php esc_html_e( 'Departure', 'abogo-booking' ); ?></span>
								<input type="date" data-abfw="end" value="<?php echo esc_attr( gmdate( 'Y-m-d', strtotime( '+15 days' ) ) ); ?>">
							</div>
							<div class="abfw-date" data-abfw="count-field" hidden>
								<span class="abfw-date-label" data-abfw="count-label"></span>
								<input type="number" data-abfw="count" min="1" step="1" value="3">
							</div>
						</div>
						<div class="abfw-total">
							<span data-abfw="length"></span>
							<strong data-abfw="total"></strong>
						</div>
						<div class="abfw-book"><?php esc_html_e( 'Book these dates', 'abogo-booking' ); ?></div>
					</div>
				</div>

				<div class="abfw-card">
					<div class="abfw-card-body abfw-recap" data-abfw="recap"></div>
				</div>
			<?php endif; ?>

		</aside>
	</div>
	<?php endif; ?>
</div>
