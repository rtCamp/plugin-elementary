<?php
/**
 * Example: cache an expensive query with the framework Cache utility.
 *
 * Shows {@see \Project_Name\Features\Vendor\rtCamp\WPPrimitives\Utils\Cache} namespacing, `remember()` and
 * group invalidation. Swap the query for your own expensive work.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Modules\Cache;

use Project_Name\Features\Vendor\rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;
use Project_Name\Features\Vendor\rtCamp\WPPrimitives\Utils\Cache;

/**
 * Class - ExampleCache
 */
final class ExampleCache implements Registrable {

	/**
	 * Cache group these entries live in (namespaced by the Cache instance).
	 */
	private const GROUP = 'queries';

	/**
	 * Framework cache, namespaced to this plugin.
	 *
	 * @var Cache
	 */
	private Cache $cache;

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->cache = new Cache( 'project_name_features' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function register_hooks(): void {
		add_action( 'save_post', [ $this, 'flush' ] );
		add_action( 'deleted_post', [ $this, 'flush' ] );
	}

	/**
	 * IDs of the most recent published posts, cached until a post changes or
	 * the entry expires.
	 *
	 * @return int[] Post IDs.
	 */
	public function get_recent_post_ids(): array {
		return $this->cache->remember(
			'recent_post_ids',
			static function (): array {
				// phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions.get_posts_get_posts -- Filters stay suppressed so the shared cache key holds the same IDs for every request.
				return get_posts(
					[
						'numberposts' => 5,
						'post_status' => 'publish',
						'fields'      => 'ids',
					]
				);
			},
			self::GROUP,
			5 * MINUTE_IN_SECONDS
		);
	}

	/**
	 * Drop every cached entry in this example's group.
	 */
	public function flush(): void {
		$this->cache->flush_group( self::GROUP );
	}
}
