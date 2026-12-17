<?php
/**
 * Tests for the uninstall routine.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Tests;

use Project_Name\Features\Core\PluginSetup;

/**
 * Class UninstallTest
 */
final class UninstallTest extends TestCase {

	/**
	 * Uninstalling removes the version option that activation writes.
	 *
	 * The file declares functions, so it can only be loaded once per run.
	 */
	public function test_uninstall_deletes_the_version_option(): void {
		( new PluginSetup() )->activate();

		if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
			define( 'WP_UNINSTALL_PLUGIN', plugin_basename( PROJECT_NAME_FEATURES_FILE ) );
		}

		require dirname( __DIR__, 2 ) . '/uninstall.php';

		$this->assertFalse( get_option( 'project_name_features_version' ) );
	}
}
