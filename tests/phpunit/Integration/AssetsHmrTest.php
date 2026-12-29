<?php
/**
 * Tests for the HMR / BrowserSync gating in the Assets class.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Tests\Integration;

use Project_Name\Features\Core\Assets;
use Project_Name\Features\Tests\TestCase;

/**
 * Class AssetsHmrTest
 *
 * Covers is_hmr_enabled() (the ENABLE_HMR master switch) and
 * is_browser_sync_disabled() (the independent DISABLE_BS override).
 */
final class AssetsHmrTest extends TestCase {

	/**
	 * Temp env file read by the Assets instance under test.
	 *
	 * @var string
	 */
	private string $env_file = '';

	/**
	 * Start each test from an empty env file.
	 */
	public function set_up(): void {
		parent::set_up();

		$this->env_file = (string) tempnam( get_temp_dir(), 'project-hmr-env-' ); // phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions.file_ops_tempnam -- Test fixture.
	}

	/**
	 * Remove the temp env file.
	 */
	public function tear_down(): void {
		wp_delete_file( $this->env_file );

		parent::tear_down();
	}

	/**
	 * Write a single KEY=value line to the temp env file.
	 *
	 * @param string $key   Variable name.
	 * @param string $value Value.
	 */
	private function write_env( string $key, string $value ): void {
		file_put_contents( $this->env_file, "{$key}={$value}\n" ); // phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions.file_ops_file_put_contents -- Test fixture.
	}

	/**
	 * Invoke a private Assets method on a fresh instance reading the temp env file.
	 *
	 * @param string $method Method name.
	 *
	 * @return mixed Return value.
	 */
	private function invoke( string $method ) {
		$ref = new \ReflectionMethod( Assets::class, $method );

		return $ref->invoke( new Assets( $this->env_file ) );
	}

	/**
	 * HMR is on when ENABLE_HMR is absent.
	 */
	public function test_hmr_enabled_by_default(): void {
		$this->assertTrue( $this->invoke( 'is_hmr_enabled' ) );
	}

	/**
	 * Off values switch HMR off.
	 */
	public function test_hmr_disabled_for_off_values(): void {
		foreach ( [ 'false', '0', 'no', 'off', 'OFF' ] as $value ) {
			$this->write_env( 'ENABLE_HMR', $value );
			$this->assertFalse( $this->invoke( 'is_hmr_enabled' ), "ENABLE_HMR={$value}" );
		}
	}

	/**
	 * Anything else keeps HMR on.
	 */
	public function test_hmr_enabled_for_on_values(): void {
		foreach ( [ 'true', '1', 'yes', 'on' ] as $value ) {
			$this->write_env( 'ENABLE_HMR', $value );
			$this->assertTrue( $this->invoke( 'is_hmr_enabled' ), "ENABLE_HMR={$value}" );
		}
	}

	/**
	 * DISABLE_BS is independent of HMR: off by default, on for truthy values.
	 */
	public function test_disable_bs_is_independent(): void {
		$this->assertFalse( $this->invoke( 'is_browser_sync_disabled' ) );

		$this->write_env( 'DISABLE_BS', 'true' );
		$this->assertTrue( $this->invoke( 'is_browser_sync_disabled' ) );
	}
}
