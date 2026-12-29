<?php
/**
 * Tests for the Shortcodes module and the ExampleShortcode.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Tests\Integration;

use Project_Name\Features\Main;
use Project_Name\Features\Modules\Shortcodes;
use Project_Name\Features\Modules\Shortcodes\ExampleShortcode;
use Project_Name\Features\Tests\TestCase;
use ReflectionMethod;

/**
 * Class ShortcodesTest
 */
final class ShortcodesTest extends TestCase {

	/**
	 * The example shortcode's tag.
	 */
	private const TAG = 'project_name_example';

	/**
	 * Drop the shortcode if a test registered it.
	 */
	public function tear_down(): void {
		remove_shortcode( self::TAG );

		parent::tear_down();
	}

	/**
	 * get_tag() returns the exact shortcode tag.
	 */
	public function test_get_tag_returns_the_tag(): void {
		$this->assertSame( self::TAG, ExampleShortcode::get_tag() );
	}

	/**
	 * The shortcode extends the framework AbstractShortcode.
	 */
	public function test_extends_framework_abstract_shortcode(): void {
		$this->assertInstanceOf(
			'rtCamp\WPPrimitives\Contracts\Abstracts\AbstractShortcode',
			new ExampleShortcode()
		);
	}

	/**
	 * The Shortcodes module manages the ExampleShortcode class.
	 */
	public function test_module_lists_the_example_shortcode(): void {
		$method = new ReflectionMethod( Shortcodes::class, 'get_classes' );

		$classes = $method->invoke( new Shortcodes() );

		$this->assertContains( ExampleShortcode::class, $classes );
	}

	/**
	 * The Shortcodes module is registered in Main (loaded as a Registrable module).
	 */
	public function test_module_registered_in_main(): void {
		$this->assertContains( Shortcodes::class, Main::CLASSES );
	}

	/**
	 * register_hooks() schedules shortcode registration on init.
	 */
	public function test_register_hooks_registers_shortcode_on_init(): void {
		$shortcode = new ExampleShortcode();
		$shortcode->register_hooks();

		$this->assertNotFalse( has_action( 'init', [ $shortcode, 'register_shortcode' ] ) );
	}

	/**
	 * register_shortcode() adds the tag to WordPress.
	 */
	public function test_register_shortcode_adds_the_tag(): void {
		( new ExampleShortcode() )->register_shortcode();

		$this->assertTrue( shortcode_exists( self::TAG ) );
	}

	/**
	 * do_shortcode() renders the default output without explicit attributes.
	 */
	public function test_renders_default_output(): void {
		( new ExampleShortcode() )->register_shortcode();

		$output = do_shortcode( '[' . self::TAG . ']' );

		$this->assertStringContainsString( 'project-name-example-shortcode', $output );
		// Default count is 5, so the plural item line is rendered.
		$this->assertStringContainsString( 'Showing 5 example items.', $output );
		// No title attribute by default, so no heading is emitted.
		$this->assertStringNotContainsString( '<h2>', $output );
	}

	/**
	 * Explicit attributes flow through to the rendered output.
	 */
	public function test_renders_with_explicit_attributes(): void {
		( new ExampleShortcode() )->register_shortcode();

		$output = do_shortcode( '[' . self::TAG . ' title="Hello" count="1"]' );

		$this->assertStringContainsString( '<h2>Hello</h2>', $output );
		// count=1 renders the singular item line.
		$this->assertStringContainsString( 'Showing 1 example item.', $output );
	}

	/**
	 * A non-string title from the shortcode_atts filter renders no heading.
	 */
	public function test_non_string_title_renders_no_heading(): void {
		( new ExampleShortcode() )->register_shortcode();

		add_filter(
			'shortcode_atts_' . self::TAG,
			static function ( array $atts ): array {
				$atts['title'] = [ 'Hello' ];

				return $atts;
			}
		);

		$output = do_shortcode( '[' . self::TAG . ' title="Hello"]' );

		$this->assertStringNotContainsString( '<h2>', $output );
		$this->assertStringContainsString( 'Showing 5 example items.', $output );
	}

	/**
	 * Attributes removed by the shortcode_atts filter render as empty values.
	 */
	public function test_missing_attributes_render_as_empty_values(): void {
		( new ExampleShortcode() )->register_shortcode();

		add_filter( 'shortcode_atts_' . self::TAG, '__return_empty_array' );

		$output = do_shortcode( '[' . self::TAG . ' title="Hello" count="3"]' );

		$this->assertStringNotContainsString( '<h2>', $output );
		$this->assertStringContainsString( 'Showing 0 example items.', $output );
	}
}
