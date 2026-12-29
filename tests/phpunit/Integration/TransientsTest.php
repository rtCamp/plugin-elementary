<?php
/**
 * Tests for the plugin ExampleTransients (framework Transients utility usage example).
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Tests\Integration;

use Project_Name\Features\Modules\Transients;
use Project_Name\Features\Modules\Transients\ExampleTransients;
use Project_Name\Features\Tests\TestCase;
use rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;
use rtCamp\WPPrimitives\Utils\Transients as FrameworkTransients;

/**
 * Class TransientsTest
 *
 * On a cache miss get_remote_payload() calls example.com, so its test pre-seeds
 * the namespaced transient and covers only the cached read. The other tests
 * check namespacing and delete through the framework Transients wrapper.
 */
final class TransientsTest extends TestCase {

	/**
	 * Prefix the example wraps its transients with.
	 */
	private const PREFIX = 'project_name_features';

	/**
	 * Logical key the example stores under (KEY const on ExampleTransients).
	 */
	private const KEY = 'remote_payload';

	/**
	 * Fully namespaced key WordPress actually stores under:
	 * strlen(prefix) ':' prefix '_' key.
	 */
	private static function namespaced_key(): string {
		return strlen( self::PREFIX ) . ':' . self::PREFIX . '_' . self::KEY;
	}

	/**
	 * Delete the namespaced transient so nothing leaks between tests.
	 */
	public function tear_down(): void {
		delete_transient( self::namespaced_key() );

		parent::tear_down();
	}

	/**
	 * The example implements the framework Registrable contract.
	 */
	public function test_implements_registrable(): void {
		$this->assertInstanceOf( Registrable::class, new ExampleTransients() );
	}

	/**
	 * The example is listed in the Transients module's classes.
	 */
	public function test_listed_in_transients_module(): void {
		$module  = new \ReflectionClass( Transients::class );
		$method  = $module->getMethod( 'get_classes' );
		$classes = $method->invoke( new Transients() );

		$this->assertContains( ExampleTransients::class, $classes );
	}

	/**
	 * A value written with the example's prefix is readable under the namespaced
	 * key but not the bare key.
	 */
	public function test_value_is_stored_under_the_namespaced_key(): void {
		( new FrameworkTransients( self::PREFIX ) )->set( self::KEY, [ 'hello' => 'world' ] );

		// Bare, unprefixed key must not resolve; the namespaced one must.
		$this->assertFalse( get_transient( self::KEY ) );
		$this->assertSame( [ 'hello' => 'world' ], get_transient( self::namespaced_key() ) );
	}

	/**
	 * On a hit, get_remote_payload() serves the cached transient without a
	 * remote request.
	 */
	public function test_get_remote_payload_serves_cached_value_within_ttl(): void {
		$payload = [
			'id'    => 7,
			'items' => [ 'a', 'b' ],
		];

		// Seed the same namespaced key the example reads from.
		set_transient( self::namespaced_key(), $payload, HOUR_IN_SECONDS );

		$first  = ( new ExampleTransients() )->get_remote_payload();
		$second = ( new ExampleTransients() )->get_remote_payload();

		$this->assertSame( $payload, $first, 'Cached payload should be returned verbatim.' );
		$this->assertSame( $first, $second, 'A second call within TTL returns the same cached value.' );

		// The underlying transient is still in place.
		$this->assertSame( $payload, get_transient( self::namespaced_key() ) );
	}

	/**
	 * Deleting the namespaced transient removes the cached value, so the next
	 * read sees a miss (false) rather than the old payload.
	 */
	public function test_delete_clears_the_namespaced_transient(): void {
		$store = new FrameworkTransients( self::PREFIX );

		$store->set( self::KEY, [ 'cached' => true ], MINUTE_IN_SECONDS );
		$this->assertSame( [ 'cached' => true ], $store->get( self::KEY ) );

		$this->assertTrue( $store->delete( self::KEY ) );
		$this->assertFalse( $store->get( self::KEY ) );
		$this->assertFalse( get_transient( self::namespaced_key() ) );
	}

	/**
	 * register_hooks() is a no-op for this example and must run without error.
	 */
	public function test_register_hooks_is_a_safe_noop(): void {
		$this->expectNotToPerformAssertions();

		( new ExampleTransients() )->register_hooks();
	}
}
