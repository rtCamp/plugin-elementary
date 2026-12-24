/**
 * Wrapper config for the `start:blocks` invocation.
 *
 * Adjusts the webpack-dev-server setup that `wp-scripts start --hot` runs for
 * blocks, with settings read from `.env.local`.
 */

/**
 * External dependencies
 */
// `quiet: true` hides dotenv's "injected env" log line.
require( 'dotenv' ).config( { path: '.env.local', quiet: true } );

/**
 * WordPress dependencies
 */
const config = require( '@wordpress/scripts/config/webpack.config' );

const DEFAULT_DEV_SERVER_PORT = 8886;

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

const devServerPort = toPort(
	process.env.BLOCKS_DEV_SERVER_PORT,
	DEFAULT_DEV_SERVER_PORT
);

/**
 * Apply the dev-server fixes to a single webpack config.
 *
 * @param {Object} singleConfig A webpack configuration object.
 * @return {Object} The same config, with the dev-server changes applied.
 */
const fixDevServer = ( singleConfig ) => {
	// Only the script config carries a devServer; the module config sets it to
	// `false` (or omits it) and needs no changes.
	if ( ! singleConfig || ! singleConfig.devServer ) {
		return singleConfig;
	}

	// wp-scripts adds a `/build` proxy hardcoded to localhost:8887. Block HMR
	// doesn't need it, and with a custom port it would hit another server.
	delete singleConfig.devServer.proxy;

	// Multiple sites can run the dev server at once, so the port is read from
	// .env.local (BLOCKS_DEV_SERVER_PORT) rather than hardcoded.
	singleConfig.devServer.port = devServerPort;

	// Restrict host checks to localhost (and the configured local host) instead
	// of the blanket `--allowed-hosts all`, to avoid DNS-rebinding exposure if
	// the port is reachable on the network.
	singleConfig.devServer.allowedHosts = [
		'localhost',
		...( process.env.WP_HOST ? [ process.env.WP_HOST ] : [] ),
	];

	return singleConfig;
};

// `--experimental-modules` makes the stock config export an array of configs
// ([ scriptConfig, moduleConfig ]); otherwise it's a single object.
module.exports = Array.isArray( config )
	? config.map( fixDevServer )
	: fixDevServer( config );
