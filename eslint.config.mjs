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
		ignores: [
			'**/*.min.js',
			'**/node_modules/**',
			'**/vendor/**',
			'assets/build/**',
		],
	},
];
