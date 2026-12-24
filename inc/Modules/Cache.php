<?php
/**
 * Cache module.
 *
 * Usage example for the rtcamp/wp-primitives Cache utility. In your own code,
 * instantiate {@see \rtCamp\WPPrimitives\Utils\Cache} directly.
 * To add another example: create it in Cache/ and add the class-string here.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Modules;

use Project_Name\Features\Modules\Cache\ExampleCache;
use rtCamp\WPPrimitives\Contracts\Abstracts\AbstractModule;

/**
 * Class - Cache
 */
final class Cache extends AbstractModule {

	/**
	 * {@inheritDoc}
	 */
	protected function get_classes(): array {
		return [
			ExampleCache::class,
		];
	}
}
