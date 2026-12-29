<?php
/**
 * Tests for the base test case.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Tests\Integration;

use Project_Name\Features\Tests\TestCase;

/**
 * Class TestCaseTest
 */
final class TestCaseTest extends TestCase {

	/**
	 * WordPress reads the annotation below, so the notice doesn't fail the test.
	 *
	 * @expectedIncorrectUsage project_name_features_example
	 */
	public function test_reads_expected_incorrect_usage(): void {
		_doing_it_wrong( 'project_name_features_example', 'Expected by this test.', '1.0.0' );

		$this->assertArrayHasKey( 'project_name_features_example', $this->caught_doing_it_wrong );
	}
}
