<?php
/**
 * Tests for the Core Components loader.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Tests\Integration;

use Project_Name\Features\Core\Components;
use Project_Name\Features\Main;
use Project_Name\Features\Tests\TestCase;
use ReflectionMethod;

/**
 * Class ComponentsTest
 */
final class ComponentsTest extends TestCase {

	/**
	 * The class extends the framework ComponentLoader.
	 */
	public function test_extends_framework_component_loader(): void {
		$this->assertInstanceOf( 'rtCamp\WPPrimitives\ComponentLoader', new Components() );
	}

	/**
	 * It is shareable, so the container hands out a single instance.
	 */
	public function test_is_shareable(): void {
		$this->assertInstanceOf( 'rtCamp\WPPrimitives\Contracts\Interfaces\Shareable', new Components() );
	}

	/**
	 * It is registered in Main and resolvable from the container.
	 */
	public function test_registered_and_shared_in_main(): void {
		$this->assertContains( Components::class, Main::CLASSES );
		$this->assertInstanceOf( Components::class, Main::get_instance()->get_shared( Components::class ) );
	}

	/**
	 * The shared resolution returns the very same instance every time.
	 */
	public function test_shared_resolves_to_a_single_instance(): void {
		$first  = Main::get_instance()->get_shared( Components::class );
		$second = Main::get_instance()->get_shared( Components::class );

		$this->assertSame( $first, $second );
	}

	/**
	 * The context slug namespaces the plugin's component asset handles.
	 */
	public function test_context_is_the_plugin_slug(): void {
		$method = new ReflectionMethod( Components::class, 'get_context' );

		$this->assertSame( 'project-name-features', $method->invoke( new Components() ) );
	}
}
