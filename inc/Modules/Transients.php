<?php
/**
 * Transients module.
 *
 * Usage example for the rtcamp/wp-primitives Transients utility. In your own
 * code, instantiate {@see \Project_Name\Features\Vendor\rtCamp\WPPrimitives\Utils\Transients} directly.
 * To add another example: create it in Transients/ and add the class-string here.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Modules;

use Project_Name\Features\Modules\Transients\ExampleTransients;
use Project_Name\Features\Vendor\rtCamp\WPPrimitives\Contracts\Abstracts\AbstractModule;

/**
 * Class - Transients
 */
final class Transients extends AbstractModule {

	/**
	 * {@inheritDoc}
	 */
	protected function get_classes(): array {
		return [
			ExampleTransients::class,
		];
	}
}
