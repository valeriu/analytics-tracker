<?php
/**
 * Uninstall routine for Analytics Tracker.
 *
 * @package AnalyticsTracker
 */

// If uninstall not called from WordPress, exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

if ( is_multisite() ) {
	$analyticstracker_site_ids = get_sites(
		array(
			'fields' => 'ids',
		)
	);

	foreach ( $analyticstracker_site_ids as $analyticstracker_site_id ) {
		switch_to_blog( (int) $analyticstracker_site_id );
		delete_option( 'analyticstracker_settings' );
		restore_current_blog();
	}
} else {
	delete_option( 'analyticstracker_settings' );
}
