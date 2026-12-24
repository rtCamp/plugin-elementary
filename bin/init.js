#! /usr/bin/env node

/* eslint no-console: 0 */

/**
 * Plugin setup: runs the `@rtcamp/wp-tooling` init engine with
 * bin/scaffold.config.js. See `npm run init -- --help` for options.
 */

/**
 * External dependencies
 */
const path = require( 'path' );
const { execFileSync } = require( 'child_process' );

/**
 * Internal dependencies
 */
const config = require( './scaffold.config' );

const argv = process.argv.slice( 2 );

// Help and list skip sync-ai: nothing changed, and extra output would break
// the `--list --json` line.
const isQuery =
	argv.includes( '--help' ) ||
	argv.includes( '-h' ) ||
	argv.includes( '--list' ) ||
	argv.includes( '--json' );

let run;
try {
	( { run } = require( '@rtcamp/wp-tooling/init' ) );
} catch ( err ) {
	if ( argv.includes( '--json' ) ) {
		// Keep the machine contract even before dependencies are installed:
		// exactly one JSON error line on stderr, exit 1.
		process.stderr.write(
			`${ JSON.stringify( {
				code: 'EENGINEMISSING',
				message:
					'Could not load @rtcamp/wp-tooling/init - run `npm install` (pilot: `npm install --install-links`).',
			} ) }\n`
		);
		process.exit( 1 );
	}
	if ( argv.includes( '--help' ) || argv.includes( '-h' ) ) {
		console.log(
			`Usage: npm run init -- [options]   (or: node bin/init.js [options])

Set up or manage this plugin via the shared @rtcamp/wp-tooling init engine.
The engine is not installed yet - run \`npm install\` (pilot:
\`npm install --install-links\`), then re-run \`npm run init -- --help\`
for the full option list.`
		);
		process.exit( 0 );
	}
	console.error(
		'\nCould not load the init engine from @rtcamp/wp-tooling.'
	);
	console.error( 'Ensure dependencies are installed (`npm install`).\n' );
	console.error( err.message );
	process.exit( 1 );
}

run( config, { root: path.resolve( __dirname, '..' ) } )
	.then( () => {
		if ( isQuery ) {
			// Let node exit on its own: process.exit() here can truncate piped stdout.
			if ( argv.includes( '--help' ) || argv.includes( '-h' ) ) {
				console.log(
					'\nAfter a successful init, this plugin also runs `npm run sync-ai`.'
				);
			}
			process.exitCode = process.exitCode || 0;
			return;
		}
		// Sync AI instruction files here, not as a chained npm script, so
		// `npm run init -- <flags>` passes the flags to init. Skipped if init failed.
		if ( ! process.exitCode ) {
			try {
				execFileSync(
					process.execPath,
					[ path.join( __dirname, 'sync-ai.js' ) ],
					{ stdio: 'inherit' }
				);
			} catch ( err ) {
				console.error(
					'\ninit succeeded but `sync-ai` failed; run `npm run sync-ai` manually.'
				);
				console.error( err.message );
			}
		}
		process.exit( process.exitCode || 0 );
	} )
	.catch( ( err ) => {
		console.error( err );
		process.exit( 1 );
	} );
