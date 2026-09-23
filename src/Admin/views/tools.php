<?php
/**
 * Admin: repairs the shop may need.
 *
 * @package    Abfw
 * @subpackage Abfw/Admin
 *
 * @var int|null $rebuilt How many bookings were written, null when nothing ran.
 */

defined( 'ABSPATH' ) || exit;

?>
<div class="wrap abfw-wrap">

	<h1><?php esc_html_e( 'Tools', 'abogo-booking' ); ?></h1>

	<?php if ( null !== $rebuilt ) : ?>
		<div class="notice notice-success is-dismissible">
			<p>
				<?php
				printf(
					/* translators: %s: number of bookings. */
					esc_html( _n( '%s booking was written back.', '%s bookings were written back.', $rebuilt, 'abogo-booking' ) ),
					esc_html( number_format_i18n( $rebuilt ) )
				);
				?>
			</p>
		</div>
	<?php endif; ?>

	<div class="abfw-card" style="max-width:680px;">
		<div class="abfw-card-head"><?php esc_html_e( 'Rebuild the bookings from the orders', 'abogo-booking' ); ?></div>
		<div class="abfw-card-body">
			<p><?php esc_html_e( 'Reads the orders again and writes back any booking missing from the list, for a shop that imported its orders or lost a row. Nothing already recorded is touched or duplicated.', 'abogo-booking' ); ?></p>

			<form method="post">
				<?php wp_nonce_field( 'abfw_rebuild', 'abfw_rebuild_nonce' ); ?>
				<?php submit_button( __( 'Rebuild', 'abogo-booking' ), 'secondary', 'submit', false ); ?>
			</form>
		</div>
	</div>
</div>
