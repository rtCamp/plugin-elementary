<?php
/**
 * Tests for the plugin Logger service.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Tests\Integration;

use Project_Name\Features\Core\Logger;
use Project_Name\Features\Helpers\Util;
use Project_Name\Features\Main;
use Project_Name\Features\Tests\TestCase;
use rtCamp\WPPrimitives\Contracts\Interfaces\Shareable;
use rtCamp\WPPrimitives\Utils\Logger as FrameworkLogger;

/**
 * Class LoggerTest
 */
final class LoggerTest extends TestCase {

	/**
	 * The class exists and extends the framework Logger.
	 */
	public function test_extends_framework_logger(): void {
		$this->assertInstanceOf( FrameworkLogger::class, new Logger() );
	}

	/**
	 * It is shareable, so the container hands out a single instance.
	 */
	public function test_is_shareable(): void {
		$this->assertInstanceOf( Shareable::class, new Logger() );
	}

	/**
	 * It is registered in Main and resolvable from the container.
	 */
	public function test_registered_and_shared_in_main(): void {
		$this->assertContains( Logger::class, Main::CLASSES );
		$this->assertInstanceOf( Logger::class, Main::get_instance()->get_shared( Logger::class ) );
	}

	/**
	 * The container instance and Util::logger() resolve to the SAME shared instance.
	 */
	public function test_util_logger_returns_the_shared_instance(): void {
		$from_container = Main::get_instance()->get_shared( Logger::class );

		$this->assertSame( $from_container, Util::logger() );
		$this->assertSame( Util::logger(), Util::logger() );
	}

	/**
	 * The plugin logger writes with the `project_name_features` prefix that init renames.
	 */
	public function test_logger_writes_the_plugin_prefix(): void {
		$file     = wp_tempnam( 'project-logger' );
		$original = (string) ini_get( 'error_log' );

		// phpcs:ignore WordPress.PHP.IniSet.Risky -- Capture this test's logger output; restored below.
		ini_set( 'error_log', $file );
		Util::logger()->info( 'prefix-check' );
		// phpcs:ignore WordPress.PHP.IniSet.Risky -- Restore the original destination.
		ini_set( 'error_log', $original );

		// phpcs:ignore WordPressVIPMinimum.Performance.FetchingRemoteData.FileGetContentsUnknown -- Reads a local temp file.
		$this->assertStringContainsString( '[INFO] [project_name_features] prefix-check', (string) file_get_contents( $file ) );
		wp_delete_file( $file );
	}
}
