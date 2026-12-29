/** Check what a new project gets from the skeleton, by both install routes. */
import { execFileSync } from 'node:child_process';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { afterAll, beforeAll, describe, expect, test } from 'vitest';

const root = path.resolve( import.meta.dirname, '../..' );
// First setup removes this test; skip it in case a project kept it.
const inSkeleton = ! fs.existsSync( path.join( root, '.wp-scaffold.json' ) );

const read = ( ...segments ) =>
	fs.readFileSync( path.join( ...segments ), 'utf8' );

const clonedFiles = () =>
	execFileSync(
		'git',
		[ 'ls-files', '--cached', '--others', '--exclude-standard' ],
		{ cwd: root, encoding: 'utf8' }
	)
		.trim()
		.split( '\n' )
		.filter( ( file ) => fs.existsSync( path.join( root, file ) ) );

// `composer create-project` downloads a git archive, which leaves out the
// export-ignore paths.
const createProjectFiles = () => {
	const ignored = read( root, '.gitattributes' )
		.match( /^\/\S+(?=\s+export-ignore$)/gm )
		.map( ( line ) => line.slice( 1 ) );
	return clonedFiles().filter(
		( file ) =>
			! ignored.some(
				( entry ) => file === entry || file.startsWith( `${ entry }/` )
			)
	);
};

const copies = [];
const copy = ( files ) => {
	const dir = fs.mkdtempSync( path.join( os.tmpdir(), 'elementary-' ) );
	copies.push( dir );
	files.forEach( ( file ) => {
		fs.mkdirSync( path.dirname( path.join( dir, file ) ), {
			recursive: true,
		} );
		fs.copyFileSync( path.join( root, file ), path.join( dir, file ) );
	} );
	return dir;
};

// First setup with the copy's own config, without the Composer and Git steps.
const runSetup = ( dir, ...flags ) => {
	execFileSync(
		process.execPath,
		[
			'-e',
			`require( '@rtcamp/wp-tooling/init' ).run(
				{ ...require( process.argv[ 1 ] + '/bin/scaffold.config.js' ), steps: { cleanup: true } },
				{ root: process.argv[ 1 ], argv: process.argv.slice( 2 ) }
			);`,
			dir,
			'--yes',
			'--name=Acme Content',
			...flags,
		],
		{ cwd: root, stdio: 'pipe' }
	);
	return dir;
};
const setUp = ( files, ...flags ) => runSetup( copy( files ), ...flags );

const listFiles = ( dir ) =>
	fs
		.readdirSync( dir, { recursive: true } )
		.filter( ( file ) => fs.statSync( path.join( dir, file ) ).isFile() )
		.sort();

const brokenLinks = ( dir ) =>
	listFiles( dir )
		.filter( ( file ) => file.endsWith( '.md' ) )
		.flatMap( ( file ) =>
			[
				...read( dir, file ).matchAll(
					/(?:\]\(|href=")(?![a-z]+:|#)([^)#"\s]+)/g
				),
			]
				.map( ( [ , link ] ) => link )
				.filter(
					( link ) =>
						! fs.existsSync(
							path.join( dir, path.dirname( file ), link )
						)
				)
				.map( ( link ) => `${ file } -> ${ link }` )
		);

const sections = ( markdown ) =>
	new Map(
		markdown
			.split( /^## /m )
			.slice( 1 )
			.map( ( section ) => section.split( /\n([^]*)/ ) )
			.map( ( [ heading, body ] ) => [ heading, body.trim() ] )
	);

describe.runIf( inSkeleton )( 'a new project', () => {
	let project;

	beforeAll( () => {
		project = setUp( clonedFiles() );
	}, 60000 );

	afterAll( () => {
		copies.forEach( ( dir ) => fs.rmSync( dir, { recursive: true } ) );
	} );

	test( 'has the same files from a git clone and from create-project', () => {
		expect( listFiles( setUp( createProjectFiles() ) ) ).toEqual(
			listFiles( project )
		);
	}, 60000 );

	test( 'has no broken links before or after setup', () => {
		// Links in project-docs/ work once setup has moved the files.
		const beforeSetup = brokenLinks( copy( createProjectFiles() ) ).filter(
			( link ) => ! link.startsWith( 'project-docs/' )
		);

		expect( beforeSetup ).toEqual( [] );
		expect( brokenLinks( project ) ).toEqual( [] );
		expect(
			brokenLinks( setUp( clonedFiles(), '--remove-examples' ) )
		).toEqual( [] );
	}, 60000 );

	test( 'has none of the skeleton-only files', () => {
		const leftovers = listFiles( project ).filter( ( file ) =>
			/project-docs|CONTRIBUTING|getting-started|internal|graphify|evals|documentation\.yml/.test(
				file
			)
		);

		expect( leftovers ).toEqual( [] );
	} );

	test( 'has docs and metadata about itself', () => {
		const projectDocs = path.join( root, 'project-docs' );
		listFiles( projectDocs ).forEach( ( file ) =>
			expect( read( project, file ) ).toBe(
				read( projectDocs, file )
					.replaceAll( 'Project Name', 'Acme Content' )
					.replaceAll( 'Project_Name', 'Acme_Content' )
					.replaceAll( 'PROJECT_NAME', 'ACME_CONTENT' )
					.replaceAll( 'project_name', 'acme_content' )
					.replaceAll( 'project-name', 'acme-content' )
			)
		);
		expect( read( project, 'README.md' ) ).toMatch(
			/^# Acme Content Features\n/
		);
		expect( read( project, 'README.md' ) ).toContain(
			'https://github.com/rtCamp/plugin-elementary'
		);
		expect( read( project, 'CHANGELOG.md' ) ).toMatch(
			/\n## Unreleased\n$/
		);
		expect( read( project, 'package.json' ) ).not.toContain(
			'github.com/rtCamp/plugin-elementary'
		);
	} );

	test( 'passes the package.json lint', () => {
		const dir = setUp( clonedFiles() );
		fs.symlinkSync(
			path.join( root, 'node_modules' ),
			path.join( dir, 'node_modules' )
		);

		expect( () =>
			execFileSync( 'npm', [ 'run', 'lint:package-json' ], {
				cwd: dir,
				stdio: 'pipe',
			} )
		).not.toThrow();
	}, 60000 );

	test( 'has guides that still read as English', () => {
		// Init also replaces the words "project name" in ordinary sentences.
		const garbled = listFiles( project ).filter(
			( file ) =>
				file.endsWith( '.md' ) &&
				read( project, file ).includes( 'acme content' )
		);

		expect( garbled ).toEqual( [] );
	} );

	test( 'has feature guides that use its own names', () => {
		// The other guides use "Acme Content" as an example on purpose.
		const dir = setUp( clonedFiles(), '--name=Nova Press' );

		[ 'docs/features.md', 'docs/tailwind.md' ].forEach( ( file ) =>
			expect( read( dir, file ) ).not.toMatch( /acme|project.name/i )
		);
	}, 60000 );

	test( 'keeps its own files when setup runs again', () => {
		const dir = setUp( clonedFiles() );
		const pkg = JSON.parse( read( dir, 'package.json' ) );
		const ours = {
			'README.md': 'Our readme',
			'SECURITY.md': 'Our policy',
			'package.json': JSON.stringify( {
				...pkg,
				homepage: 'https://example.com',
			} ),
		};
		Object.entries( ours ).forEach( ( [ file, content ] ) =>
			fs.writeFileSync( path.join( dir, file ), content )
		);

		runSetup( dir, '--reinit' );
		// Without its record, init takes the project for a fresh clone.
		fs.rmSync( path.join( dir, '.wp-scaffold.json' ) );
		runSetup( dir );

		expect( read( dir, 'README.md' ) ).toBe( ours[ 'README.md' ] );
		expect( read( dir, 'SECURITY.md' ) ).toBe( ours[ 'SECURITY.md' ] );
		expect( JSON.parse( read( dir, 'package.json' ) ).homepage ).toBe(
			'https://example.com'
		);
	}, 60000 );

	test( 'follows the same AI rules as the skeleton', () => {
		[ 'AGENTS.md', '.github/copilot-instructions.md' ].forEach(
			( file ) => {
				const skeleton = sections( read( root, file ) );
				const shared = [
					...sections( read( root, 'project-docs', file ) ),
				];

				expect( shared.length ).toBeGreaterThan( 0 );
				shared.forEach( ( [ heading, body ] ) =>
					expect( body ).toBe( skeleton.get( heading ) )
				);
			}
		);
	} );
} );
