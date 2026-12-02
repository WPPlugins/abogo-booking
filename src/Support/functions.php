<?php

namespace AdvancedBooking\Support;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether Pro (premium) code is allowed to run on this site.
 *
 * Single gate for every Pro-only feature: it wraps the licence check so the rest
 * of the plugin never calls the SDK directly. Returns false while the paid version
 * is not configured yet, so the free build always behaves normally.
 *
 * abfw_fs() stays in the global namespace (Freemius convention), hence the
 * leading backslash.
 *
 * @return bool
 */
function is_premium() {
	// Lets the paid features be tried on a development site, before any licence exists.
	if ( defined( 'ABFW_PREMIUM_DEV' ) && ABFW_PREMIUM_DEV ) {
		return true;
	}

	return function_exists( 'abfw_fs' ) && \abfw_fs() && \abfw_fs()->can_use_premium_code();
}

/**
 * Whether the shop has the Professional plan, bought or on trial, rather than Personal.
 *
 * On a development site, setting ABFW_PREMIUM_DEV to 'personal' tries the Personal plan.
 *
 * @return bool
 */
function is_professional() {
	if ( defined( 'ABFW_PREMIUM_DEV' ) && ABFW_PREMIUM_DEV ) {
		return 'personal' !== ABFW_PREMIUM_DEV;
	}

	return is_premium() && ( \abfw_fs()->is_plan( 'professional' ) || \abfw_fs()->is_trial_plan( 'professional' ) );
}
