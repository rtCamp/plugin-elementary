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
			// The WordPress 6.9 release of this package has a broken `types` path,
			// so the import resolver cannot find it. WordPress loads it at runtime.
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
