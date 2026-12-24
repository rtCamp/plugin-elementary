module.exports = {
	rootDir: '../../',
	// Replaces @wordpress/jest-preset-default, which @wordpress/scripts 36
	// dropped. babel-jest reads babel.config.js.
	testEnvironment: 'jsdom',
	testMatch: [
		'**/__tests__/**/*.[jt]s?(x)',
		'**/test/*.[jt]s?(x)',
		'**/?(*.)test.[jt]s?(x)',
	],
	moduleNameMapper: {
		'\\.(scss|css)$': '<rootDir>/tests/js/mocks/style-mock.js',
	},
	setupFiles: [ '<rootDir>/tests/js/setup-globals' ],
	testPathIgnorePatterns: [
		'<rootDir>/.git',
		'<rootDir>/node_modules',
		'<rootDir>/assets/build',
		'<rootDir>/vendor',
		// Add more specific patterns here if needed.
	],
	coveragePathIgnorePatterns: [
		'<rootDir>/node_modules',
		'<rootDir>/assets/build/',
		// Add more specific patterns here if needed.
	],
	modulePathIgnorePatterns: [
		// Add more specific patterns here if needed.
	],
	coverageReporters: [ 'lcov' ],
	coverageDirectory: '<rootDir>/tests/logs',
	reporters: [
		[ 'jest-silent-reporter', { useDots: true } ],
		'github-actions',
	],
};
