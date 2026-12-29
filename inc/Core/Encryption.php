<?php
/**
 * Plugin encryption service.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Core;

use Project_Name\Features\Vendor\rtCamp\WPPrimitives\Contracts\Interfaces\Shareable;
use Project_Name\Features\Vendor\rtCamp\WPPrimitives\Utils\Encryptor;

/**
 * Class - Encryption
 *
 * Shared Encryptor keyed by PROJECT_NAME_FEATURES_ENCRYPTION_KEY, which you
 * define in wp-config.php. There is no salt fallback, so rotating WordPress
 * salts can't break encrypted data. Use it via Util::encryption()->encrypt()
 * and ->decrypt().
 */
final class Encryption extends Encryptor implements Shareable {

	/**
	 * Resolve the plugin's encryption key.
	 *
	 * @return string The encryption key.
	 *
	 * @throws \RuntimeException If PROJECT_NAME_FEATURES_ENCRYPTION_KEY is not defined or is empty.
	 */
	protected function key(): string {
		if ( defined( 'PROJECT_NAME_FEATURES_ENCRYPTION_KEY' ) && '' !== PROJECT_NAME_FEATURES_ENCRYPTION_KEY ) {
			return (string) PROJECT_NAME_FEATURES_ENCRYPTION_KEY;
		}

		return parent::key();
	}
}
