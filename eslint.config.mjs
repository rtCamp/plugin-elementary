/**
 * rtCamp shared ESLint flat config.
 *
 * Extends @rtcamp/eslint-config (which bundles @wordpress/eslint-plugin,
 * eslint-comments, and the jest config for test files). Only the
 * project-specific ignores are layered on top.
 */
import rtCampConfig from '@rtcamp/eslint-config';

export default [
	...rtCampConfig,
	{
		settings: {
			// WP 6.9's package has a broken `types` path, so the resolver misses it.
			'import/core-modules': [ '@wordpress/block-editor' ],
		},
	},
	{
		ignores: [
			'**/*.min.js',
			'**/node_modules/**',
			'**/vendor/**',
			'assets/build/**',
		],
	},
];
