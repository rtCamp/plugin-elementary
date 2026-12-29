<?php
/**
 * Tests for the uninstall routine.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Tests\Integration;

use Project_Name\Features\Core\PluginSetup;
// wp:example:cron.
use Project_Name\Features\Modules\Cron\ExampleCronJob;
// wp:example:cron:end.
// wp:example:roles.
use Project_Name\Features\Modules\Roles\ExampleUserRole;
// wp:example:roles:end.
use Project_Name\Features\Tests\TestCase;

/**
 * Class UninstallTest
 */
final class UninstallTest extends TestCase {

	/**
	 * Uninstalling removes the data the plugin stores.
	 *
	 * The file declares functions, so it can only be loaded once per run.
	 */
	public function test_uninstall_deletes_the_stored_data(): void {
		( new PluginSetup() )->activate();
		// wp:example:settings.
		update_option( 'project_name_features_example_text', 'saved' );
		// wp:example:settings:end.
		// wp:example:roles.
		( new ExampleUserRole() )->maybe_update_role();
		// wp:example:roles:end.
		// wp:example:cron.
		( new ExampleCronJob() )->maybe_schedule();
		// wp:example:cron:end.

		if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
			define( 'WP_UNINSTALL_PLUGIN', plugin_basename( PROJECT_NAME_FEATURES_FILE ) );
		}

		require dirname( __DIR__, 3 ) . '/uninstall.php';

		$this->assertFalse( get_option( 'project_name_features_version' ) );
		// wp:example:settings.
		$this->assertFalse( get_option( 'project_name_features_example_text' ) );
		// wp:example:settings:end.
		// wp:example:roles.
		$this->assertFalse( get_option( 'project_name_content_editor_role_version' ) );
		$this->assertNull( get_role( 'project_name_content_editor' ) );
		// wp:example:roles:end.
		// wp:example:cron.
		$this->assertFalse( wp_next_scheduled( ExampleCronJob::HOOK ) );
		// wp:example:cron:end.
	}
}
