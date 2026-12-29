<?php
/**
 * Example: cache an expensive remote request with the framework Transients utility.
 *
 * Shows {@see \Project_Name\Features\Vendor\rtCamp\WPPrimitives\Utils\Transients} caching a remote HTTP call.
 * Call get_remote_payload() from a block, shortcode or REST route.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Modules\Transients;

use Project_Name\Features\Vendor\rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;
use Project_Name\Features\Vendor\rtCamp\WPPrimitives\Utils\Transients;

/**
 * Class - ExampleTransients
 */
final class ExampleTransients implements Registrable {

	/**
	 * Logical transient key (namespaced by the Transients instance).
	 */
	private const KEY = 'remote_payload';

	/**
	 * Framework transients, namespaced to this plugin.
	 *
	 * @var Transients
	 */
	private Transients $transients;

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->transients = new Transients( 'project_name_features' );
	}

	/**
	 * {@inheritDoc}
	 *
	 * No hooks: callers use get_remote_payload() directly.
	 */
	public function register_hooks(): void {}

	/**
	 * A remote JSON payload, cached in a transient for an hour.
	 *
	 * @return array<mixed> Decoded payload, or [] on failure.
	 */
	public function get_remote_payload(): array {
		$cached = $this->transients->get( self::KEY );
		if ( false !== $cached ) {
			return (array) $cached;
		}

		// phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions.wp_remote_get_wp_remote_get -- Example demonstrating a remote fetch cached in a transient.
		$response = wp_remote_get( 'https://example.com/api/data.json', [ 'timeout' => 3 ] );
		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			return [];
		}

		$data = json_decode( wp_remote_retrieve_body( $response ), true );
		$data = is_array( $data ) ? $data : [];

		$this->transients->set( self::KEY, $data, HOUR_IN_SECONDS );

		return $data;
	}
}
