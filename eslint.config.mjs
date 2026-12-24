/**
 * rtCamp shared ESLint flat config.
 *
 * Extends `@rtcamp/eslint-config` (which bundles `@wordpress/eslint-plugin`,
 * eslint-comments and the jest config for test files) with project ignores.
 */
import rtCampConfig from '@rtcamp/eslint-config';

export default [
	...rtCampConfig,
	{
		ignores: [
			'**/*.min.js',
			'**/node_modules/**',
			'**/vendor/**',
			'assets/build/**',
		],
	},
];
