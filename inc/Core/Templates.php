<?php
/**
 * Plugin template loading, with theme overrides.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Core;

use Project_Name\Features\Vendor\rtCamp\WPPrimitives\Contracts\Interfaces\Shareable;
use Project_Name\Features\Vendor\rtCamp\WPPrimitives\TemplateLoader;

/**
 * Class - Templates
 *
 * Template parts the active theme can override (child theme > parent theme >
 * plugin). Use it via Util::templates()->render( $slug ) or ->get( $slug ).
 */
final class Templates extends TemplateLoader implements Shareable {

	/**
	 * Hook prefix for all of this loader's filters and actions.
	 */
	private const HOOK_PREFIX = 'project_name_features';

	/**
	 * Template directory, relative to the plugin root.
	 */
	private const TEMPLATE_DIR = 'templates';

	/**
	 * Directory name themes override templates into: theme/project-name-features/.
	 */
	private const TEMPLATE_THEME_DIR = 'project-name-features';

	/**
	 * Configure the loader with the plugin's template paths.
	 */
	public function __construct() {
		parent::__construct(
			self::HOOK_PREFIX,
			PROJECT_NAME_FEATURES_PATH . self::TEMPLATE_DIR,
			self::TEMPLATE_THEME_DIR
		);
	}
}
