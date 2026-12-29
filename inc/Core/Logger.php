<?php
/**
 * Plugin logger service.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Core;

use Project_Name\Features\Vendor\rtCamp\WPPrimitives\Contracts\Interfaces\Shareable;
use Project_Name\Features\Vendor\rtCamp\WPPrimitives\Utils\Logger as FrameworkLogger;

/**
 * Class - Logger
 *
 * Shared logger prefixed with the plugin slug. Silent unless WP_DEBUG; use it
 * via Helpers\Util::logger().
 */
final class Logger extends FrameworkLogger implements Shareable {

	/**
	 * Constructor.
	 */
	public function __construct() {
		parent::__construct( 'project_name_features' );
	}
}
