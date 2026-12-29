<?php
/**
 * Example custom user role.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Modules\Roles;

use Project_Name\Features\Vendor\rtCamp\WPPrimitives\Contracts\Abstracts\AbstractUserRole;

/**
 * Class - ExampleUserRole
 *
 * A "Content Editor" role with limited capabilities. Bump {@see get_version()}
 * when the capabilities change and the role is re-registered on the next admin
 * request.
 */
final class ExampleUserRole extends AbstractUserRole {

	/**
	 * {@inheritDoc}
	 */
	public static function get_slug(): string {
		return 'project_name_content_editor';
	}

	/**
	 * {@inheritDoc}
	 *
	 * @todo Overloaded until AbstractUserRole::get_display_name() is typed as string.
	 *
	 * @return string
	 */
	protected function get_display_name(): string {
		return __( 'Content Editor', 'project-name-features' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_capabilities(): array {
		return [
			'read'                   => true,
			'edit_posts'             => true,
			'edit_published_posts'   => true,
			'publish_posts'          => true,
			'delete_posts'           => false,
			'delete_published_posts' => false,
			'upload_files'           => true,
		];
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_version(): int {
		return 1;
	}
}
