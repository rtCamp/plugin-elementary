<?php
/**
 * Runs when the plugin is deleted from the Plugins screen.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features;

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

/**
 * Uninstalls the plugin from the site, or from every site on a network.
 */
function run_uninstaller(): void {
	if ( ! is_multisite() ) {
		uninstall();
		return;
	}

	$site_ids = get_sites(
		[
			'fields' => 'ids',
			'number' => 0,
		]
	);

	foreach ( $site_ids as $site_id ) {
		switch_to_blog( $site_id ); // phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions.switch_to_blog_switch_to_blog -- The state doesn't matter during uninstall.
		uninstall();
		restore_current_blog();
	}
}

/**
 * Deletes the current site's plugin data. Add anything else the plugin stores.
 */
function uninstall(): void {
	delete_option( 'project_name_features_version' );
	// wp:example:settings.
	delete_option( 'project_name_features_example_text' );
	// wp:example:settings:end.
	// wp:example:roles.
	delete_option( 'project_name_content_editor_role_version' );
	remove_role( 'project_name_content_editor' );
	// wp:example:roles:end.
	// wp:example:cron.
	wp_clear_scheduled_hook( 'project_name_features_daily_cleanup' );
	// wp:example:cron:end.
}

run_uninstaller();
