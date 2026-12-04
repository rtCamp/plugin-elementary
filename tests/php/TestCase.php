<?php
/**
 * Provide a base class for all unit tests by extending WP_UnitTestCase.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Tests;

use WP_UnitTestCase;

/**
 * Class TestCase
 *
 * @since 1.0.0
 */
abstract class TestCase extends WP_UnitTestCase {

	/**
	 * Empty WordPress' admin menu globals so a test registers pages from scratch.
	 */
	protected function reset_admin_menu(): void {
		// phpcs:disable WordPress.WP.GlobalVariablesOverride.Prohibited -- Test isolation.
		$GLOBALS['menu']             = [];
		$GLOBALS['submenu']          = [];
		$GLOBALS['admin_page_hooks'] = [];
		// phpcs:enable WordPress.WP.GlobalVariablesOverride.Prohibited
	}
}
