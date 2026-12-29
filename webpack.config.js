/**
 * External dependencies
 */
const fs = require( 'fs' );
const path = require( 'path' );
const CssMinimizerPlugin = require( 'css-minimizer-webpack-plugin' );
const RemoveEmptyScriptsPlugin = require( 'webpack-remove-empty-scripts' );

/**
 * WordPress dependencies
 */
const { getAsBooleanFromENV } = require( '@wordpress/scripts/utils' );

// BrowserSync runs only in watch mode. wp-scripts injects `watch` into argv for
// `wp-scripts start` (without --no-watch), and --hot implies watching too.
const isWatch =
	process.argv.includes( '--watch' ) ||
	process.argv.includes( 'watch' ) ||
	process.argv.includes( '--hot' );

if ( isWatch ) {
	// `quiet: true` hides dotenv's "injected env" log line.
	require( 'dotenv' ).config( { path: '.env.local', quiet: true } );
}

// HMR switch (ENABLE_HMR in .env.local), on unless set to an off value. Keep it
// in step with is_hmr_enabled() in inc/Core/Assets.php.
const hmrFlag = String( process.env.ENABLE_HMR || '' ).toLowerCase();
const isHmrEnabled = ! [ 'false', '0', 'no', 'off' ].includes( hmrFlag );

const DEFAULT_BS_PORT = 3003;

/**
 * Parse a TCP port from an env value, falling back when it is missing or not a
 * valid port number (1-65535).
 *
 * @param {string|undefined} value    Raw env value.
 * @param {number}           fallback Port to use when `value` is invalid.
 * @return {number} A valid port.
 */
const toPort = ( value, fallback ) => {
	// Digits only: parseInt would read '8888foo' as 8888, and Number would accept hex.
	const port = /^\d+$/.test( String( value ?? '' ) ) ? Number( value ) : NaN;
	return Number.isInteger( port ) && port >= 1 && port <= 65535
		? port
		: fallback;
};

const bsPort = toPort( process.env.BS_PORT, DEFAULT_BS_PORT );

const BROWSER_SYNC_FILES = [
	'assets/build/css/**/*.css',
	'assets/build/js/**/*.js',
	'**/*.php',
	'!vendor/**',
	'!vendor-prefixed/**',
	'!assets/build/**/*.php',
	'!assets/build/**/*.map',
	'!assets/build/**/*.hot-update.*',
];

/**
 * Create BrowserSync only for watch mode.
 *
 * CSS is injected in place; other changes reload the page. WP_HOST and the SSL
 * paths in .env.local are used when set.
 *
 * @return {Array} BrowserSync plugin instances.
 */
const getBrowserSyncPlugins = () => {
	if ( ! isWatch || ! isHmrEnabled ) {
		return [];
	}

	const BrowserSyncPlugin = require( 'browser-sync-webpack-plugin' );

	return [
		new BrowserSyncPlugin(
			{
				port: bsPort,
				...( process.env.WP_HOST ? { host: process.env.WP_HOST } : {} ),
				...( process.env.WP_SSL_KEY && process.env.WP_SSL_CERT
					? {
							https: {
								key: process.env.WP_SSL_KEY,
								cert: process.env.WP_SSL_CERT,
							},
						}
					: {} ),
				files: BROWSER_SYNC_FILES,
				notify: false,
				open: false,
				logSnippet: false,
				ghostMode: false,
			},
			{
				injectCss: true,
			}
		),
	];
};

const hasExperimentalModulesFlag = getAsBooleanFromENV(
	'WP_EXPERIMENTAL_MODULES'
);
let scriptConfig, moduleConfig;

if ( hasExperimentalModulesFlag ) {
	[
		scriptConfig,
		moduleConfig,
	] = require( '@wordpress/scripts/config/webpack.config' );
} else {
	scriptConfig = require( '@wordpress/scripts/config/webpack.config' );
}

// Drop wp-scripts' copy plugin (class name `CopyPlugin`): `build:blocks` owns
// block output, and this build would otherwise copy src/blocks/ into
// assets/build/js/blocks/. The other block plugins stay because the script and
// CSS builds depend on them.
const sharedConfig = {
	...scriptConfig,
	watchOptions: {
		...( scriptConfig.watchOptions || {} ),
		// Ignore build output so webpack doesn't rebuild, and BrowserSync reload,
		// in a loop.
		ignored: [
			'**/node_modules/**',
			path.resolve( process.cwd(), 'assets', 'build', '**' ),
		],
	},
	output: {
		path: path.resolve( process.cwd(), 'assets', 'build', 'js' ),
		filename: '[name].js',
		chunkFilename: '[name].js',
	},
	plugins: [
		...scriptConfig.plugins
			.filter( ( plugin ) => 'CopyPlugin' !== plugin.constructor.name )
			.map( ( plugin ) => {
				if ( plugin.constructor.name === 'MiniCssExtractPlugin' ) {
					plugin.options.filename = '../css/[name].css';
				}
				return plugin;
			} ),
		new RemoveEmptyScriptsPlugin(),
	],
	optimization: {
		...scriptConfig.optimization,
		splitChunks: {
			...scriptConfig.optimization.splitChunks,
		},
		minimizer: scriptConfig.optimization.minimizer.concat( [
			new CssMinimizerPlugin(),
		] ),
	},
};

/**
 * Recursively collect webpack entries from a directory.
 *
 * Entry names mirror the source path without the extension, so
 * `src/js/admin/widget.js` builds to `assets/build/js/admin/widget.js`. Names
 * starting with `_` or `.` are skipped; use `_` for partials. Two files that
 * differ only by extension map to the same entry (the last one wins), and
 * symlinked directories are not walked.
 *
 * @param {string}   dir              Base directory to scan (relative to cwd).
 * @param {string[]} extensions       File extensions to include (with the dot).
 * @param {string[]} [excludeDirs=[]] Directory names to skip while walking.
 * @return {Object} Map of entry name to absolute file path.
 */
const collectEntries = ( dir, extensions, excludeDirs = [] ) => {
	const entries = {};
	const root = path.resolve( process.cwd(), dir );

	if ( ! fs.existsSync( root ) ) {
		return entries;
	}

	const walk = ( current ) => {
		fs.readdirSync( current, { withFileTypes: true } ).forEach(
			( entry ) => {
				if (
					entry.name.startsWith( '_' ) ||
					entry.name.startsWith( '.' )
				) {
					return;
				}

				const fullPath = path.join( current, entry.name );

				if ( entry.isDirectory() ) {
					if ( ! excludeDirs.includes( entry.name ) ) {
						walk( fullPath );
					}
					return;
				}

				if ( ! extensions.includes( path.extname( entry.name ) ) ) {
					return;
				}

				const name = path
					.relative( root, fullPath )
					.replace( /\.[^/.]+$/, '' )
					.split( path.sep )
					.join( '/' );

				entries[ name ] = fullPath;
			}
		);
	};

	walk( root );

	return entries;
};

// Each stylesheet under src/css builds to the same path under assets/build/css.
const styles = {
	...sharedConfig,
	entry: () => collectEntries( './src/css', [ '.css', '.scss', '.sass' ] ),
	module: {
		...sharedConfig.module,
	},
	plugins: [
		...sharedConfig.plugins.filter(
			( plugin ) =>
				plugin.constructor.name !== 'DependencyExtractionWebpackPlugin'
		),
	],
};

// Script entries from src/js. `modules` is built separately as ES modules below.
const scripts = {
	...sharedConfig,
	entry: () =>
		collectEntries(
			'./src/js',
			[ '.js', '.jsx', '.ts', '.tsx' ],
			[ 'modules' ]
		),
	plugins: [ ...sharedConfig.plugins, ...getBrowserSyncPlugins() ],
};

let moduleScripts = {};
if ( hasExperimentalModulesFlag ) {
	moduleScripts = {
		...moduleConfig,
		entry: () =>
			collectEntries( './src/js/modules', [
				'.js',
				'.jsx',
				'.ts',
				'.tsx',
			] ),
		output: {
			...moduleConfig.output,
			path: path.resolve(
				process.cwd(),
				'assets',
				'build',
				'js',
				'modules'
			),
			filename: '[name].js',
			chunkFilename: '[name].js',
		},
	};
}

const customExports = [ scripts, styles ];

if ( hasExperimentalModulesFlag ) {
	customExports.push( moduleScripts );
}

module.exports = customExports;
