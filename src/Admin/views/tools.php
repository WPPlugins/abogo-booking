<?php
/**
 * Admin: repairs the shop may need.
 *
 * @package    Abfw
 * @subpackage Abfw/Admin
 *
 * @var int|null $rebuilt     How many bookings were written, null when nothing ran.
 * @var bool     $saved       Whether the uninstall choice was just saved.
 * @var string   $remove_data Whether deleting the plugin deletes its data, yes or no.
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

	<?php if ( $saved ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'abogo-booking' ); ?></p></div>
	<?php endif; ?>

	<div class="abfw-card abfw-tool-card">
		<div class="abfw-card-head"><?php esc_html_e( 'Rebuild the bookings from the orders', 'abogo-booking' ); ?></div>
		<div class="abfw-card-body">
			<p><?php esc_html_e( 'Reads the orders again and writes back any booking missing from the list, for a shop that imported its orders or lost a row. Nothing already recorded is touched or duplicated.', 'abogo-booking' ); ?></p>

			<form method="post">
				<?php wp_nonce_field( 'abfw_rebuild', 'abfw_rebuild_nonce' ); ?>
				<?php submit_button( __( 'Rebuild', 'abogo-booking' ), 'secondary', 'submit', false ); ?>
			</form>
		</div>
	</div>

	<div class="abfw-card abfw-tool-card">
		<div class="abfw-card-head"><?php esc_html_e( 'Delete data on uninstall', 'abogo-booking' ); ?></div>
		<div class="abfw-card-body">
			<form method="post">
				<?php wp_nonce_field( 'abfw_save_settings', 'abfw_settings_nonce' ); ?>
				<input type="hidden" name="abfw_tab" value="tools">
				<p>
					<label>
						<input type="checkbox" name="remove_data" value="yes" <?php checked( $remove_data, 'yes' ); ?>>
						<?php esc_html_e( 'Delete every booking, setting and product rule when the plugin is deleted', 'abogo-booking' ); ?>
					</label>
				</p>
				<p class="description"><?php esc_html_e( 'Leave this off to keep everything in case you install the plugin again.', 'abogo-booking' ); ?></p>
				<?php submit_button( __( 'Save changes', 'abogo-booking' ), 'primary', 'submit', false ); ?>
			</form>
		</div>
	</div>
</div>
