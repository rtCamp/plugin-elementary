#! /usr/bin/env node

/* eslint no-console: 0 */

/**
 * Runs the framework's sync-ai-instructions.js, or skips if wp-primitives isn't
 * installed yet. Arguments are forwarded: `npm run sync-ai -- --check`.
 */

const fs = require( 'fs' );
const { spawnSync } = require( 'child_process' );

const script =
	'vendor-prefixed/rtcamp/wp-primitives/bin/sync-ai-instructions.js';

if ( ! fs.existsSync( script ) ) {
	console.log(
		'sync-ai: rtcamp/wp-primitives is not installed yet; run `composer install` first. Skipping.'
	);
	process.exit( 0 );
}

process.exit(
	spawnSync( 'node', [ script, ...process.argv.slice( 2 ) ], {
		stdio: 'inherit',
	} ).status ?? 0
);
