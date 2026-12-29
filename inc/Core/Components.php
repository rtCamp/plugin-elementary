<?php
/**
 * Plugin component loader.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Core;

use Project_Name\Features\Main;
use Project_Name\Features\Vendor\rtCamp\WPPrimitives\AssetLoader;
use Project_Name\Features\Vendor\rtCamp\WPPrimitives\ComponentLoader;
use Project_Name\Features\Vendor\rtCamp\WPPrimitives\Contracts\Interfaces\Shareable;

/**
 * Class Components
 *
 * The active theme can override these components (child theme first, then parent).
 */
final class Components extends ComponentLoader implements Shareable {

	/**
	 * Context slug used to namespace the plugin's component asset handles.
	 */
	protected function get_context(): string {
		return 'project-name-features';
	}

	/**
	 * Resolve the plugin's shared asset loader (its Assets instance).
	 *
	 * @return AssetLoader Shared plugin asset loader.
	 */
	protected function get_asset_loader(): AssetLoader {
		/**
		 * Shared plugin asset loader.
		 *
		 * @var Assets $assets
		 */
		$assets = Main::get_instance()->get_shared( Assets::class );

		return $assets;
	}
}
