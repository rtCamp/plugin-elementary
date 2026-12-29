/** @type {import('stylelint').Config} */
export default {
	extends: '@rtcamp/stylelint-config',
	ignoreFiles: [
		'**/*.js',
		'**/*.jsx',
		'**/*.json',
		'**/*.php',
		'assets/build/**/*.css',
		'tests/**',
		'vendor/**',
	],
	rules: {
		'scss/at-rule-no-unknown': [
			true,
			{
				ignoreAtRules: [
					'tailwind',
					'apply',
					'layer',
					'config',
					'plugin',
					'source',
					'theme',
					'utility',
					'variant',
					'custom-variant',
					'reference',
				],
			},
		],
	},
};
