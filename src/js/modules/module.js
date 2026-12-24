/**
 * Example script module.
 *
 * Enqueued on every front-end page by Assets::register_module_scripts().
 * Replace it with your module code, or remove the enqueue if the project has
 * no front-end module.
 */

/**
 * WordPress dependencies
 */
import { store } from '@wordpress/interactivity';

store( 'project-name-features/module', {
	state: {
		ready: true,
	},
} );
