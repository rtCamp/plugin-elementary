/**
 * rtCamp shared ESLint flat config.
 *
 * Extends the Jest entry of `@rtcamp/eslint-config` (which bundles
 * `@wordpress/eslint-plugin`, eslint-comments and the Jest rules for test files)
 * with project ignores.
 */
import rtCampConfig from '@rtcamp/eslint-config/jest';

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
