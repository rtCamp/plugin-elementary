<?php
/**
 * Tests for the plugin Logger service.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Tests;

use Project_Name\Features\Core\Logger;
use Project_Name\Features\Helpers\Util;
use Project_Name\Features\Main;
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
}
