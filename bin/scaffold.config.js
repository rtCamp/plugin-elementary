/**
 * Scaffold config for plugin-elementary, read by bin/init.js and passed to the
 * `@rtcamp/wp-tooling` init engine.
 *
 * The `Project_Name` / `project-name` tokens already cover the composer package
 * and PHP namespace, so no explicit tokens are needed. Search tokens can appear
 * verbatim here because the engine never search-replaces files under bin/.
 *
 * Every optional capability is keep-or-remove at init time. Removing one deletes
 * its classes, its `inc/Modules/<X>.php` file and its `Main::CLASSES` line (via
 * the `wp:example:<key>` marker in inc/Main.php). Capabilities with their own
 * deps or build config (Tailwind, HMR) are `features`, so the engine can add and
 * remove those deps on toggle.
 */

const fs = require( 'fs' );
const path = require( 'path' );

const mainFile = ( api ) => `${ api.identity.package.split( '/' )[ 1 ] }.php`;
const tailwindConst = ( api ) =>
	`${ api.identity.constantPrefix }_FEATURES_ENABLE_TAILWIND`;

// One keep/remove capability. inc/Main.php is always stripped (its Main::CLASSES
// line); `module` also removes the module file, its class dir and its test, so
// the suite never references deleted classes. `strip`/`remove` add extra files
// or globs. `tests` overrides the default `tests/phpunit/Integration/<module>Test.php`; pass `[]`
// for a capability with no test.
const capability = (
	key,
	label,
	category,
	{ module, strip = [], remove = [], tests } = {}
) => ( {
	key,
	label,
	category,
	// Reported by `--list --json`.
	module: module || null,
	marker: `wp:example:${ key }`,
	strip: [ 'inc/Main.php', ...strip ],
	remove: [
		...( module
			? [ `inc/Modules/${ module }.php`, `inc/Modules/${ module }` ]
			: [] ),
		...( tests ||
			( module
				? [ `tests/phpunit/Integration/${ module }Test.php` ]
				: [] ) ),
		...remove,
	],
} );

// A keep/remove CI workflow. Each is a thin caller of a reusable workflow in
// rtCamp/wp-shared-workflows, so deselecting one just deletes the file.
const workflow = ( key, label, file ) => ( {
	key,
	label,
	category: 'Developer Tooling',
	module: null,
	marker: `wp:ci:${ key }`,
	strip: [],
	remove: [ `.github/workflows/${ file }` ],
} );

// plugin-elementary's own files, removed on first setup. `.gitattributes` also
// keeps some of them out of the `composer create-project` archive; the rest ship
// in it because the docs link to them until setup replaces those.
const SKELETON_FILES = [
	'.gitattributes',
	'.claude/skills/scaffold/evals',
	'.claude/skills/setup/evals',
	'.github/CODEOWNERS',
	'.github/ISSUE_TEMPLATE/bug.yml',
	'.github/ISSUE_TEMPLATE/config.yml',
	'.github/ISSUE_TEMPLATE/feature.yml',
	'.github/labels.yml',
	'.github/release-starter',
	'.github/workflows/documentation.yml',
	'.github/workflows/release-starter.yml',
	'CONTRIBUTING.md',
	'SECURITY.md',
	'docs/getting-started.md',
	'docs/internal',
	'graphify-out',
	'scripts/graphify',
	'tests/js/starter-files.test.js',
];

// Files with a version for the new project in project-docs/, at the same path.
const PROJECT_DOCS = [
	'.github/copilot-instructions.md',
	'AGENTS.md',
	'CHANGELOG.md',
	'CLAUDE.md',
	'README.md',
	'docs/index.md',
	'docs/initialization.md',
];

module.exports = {
	kind: 'plugin',
	vendor: 'rtcamp',

	source: {
		name: 'Project Name',
		namespace: 'Project_Name\\Features',
		package: 'rtcamp/plugin-elementary',
	},

	namespace: ( id ) => `${ id.pascalSnake }\\Features`,
	package: ( id ) => `rtcamp/${ id.kebab }-features`,

	version: '1.0.0',

	fields: [
		{ key: 'name', label: 'Plugin Name' },
		{ key: 'version', label: 'Version' },
		{ key: 'textDomain', label: 'Text Domain' },
		{ key: 'package', label: 'Package' },
		{ key: 'namespace', label: 'Namespace' },
		{ key: 'functionPrefix', label: 'Function Prefix' },
		{ key: 'constantPrefix', label: 'Constant Prefix' },
	],

	versionFiles: [
		{
			path: ( target ) => `${ target.kebab }-features.php`,
			kind: 'php-header',
		},
		{ path: 'package.json', kind: 'json', key: 'version' },
	],

	steps: { composer: true, cleanup: true, git: true, hooks: true },

	// Dep/build-config-carrying capabilities. Toggling adds/removes their deps.
	featuresDir: 'bin/features',
	features: [
		{
			key: 'tailwind',
			label: 'Tailwind CSS',
			category: 'Editor & Front-end',
			description:
				'Tailwind v4 (opt-in). Adds the entry CSS, PostCSS config and deps, and flips the ENABLE_TAILWIND constant that gates the enqueue.',
			apply: {
				files: [
					{
						from: 'tailwind/tailwind.css',
						to: 'src/css/tailwind.css',
					},
					{
						from: 'tailwind/postcss.config.js',
						to: 'postcss.config.js',
					},
				],
				devDependencies: {
					'@rtcamp/tailwind-config': '^1.1.0',
					tailwindcss: '^4.3.0',
					'@tailwindcss/postcss': '^4.3.0',
				},
			},
			onEnable: ( api ) =>
				api.setDefine( mainFile( api ), tailwindConst( api ), true ),
			onDisable: ( api ) =>
				api.setDefine( mainFile( api ), tailwindConst( api ), false ),
			detect: ( api ) =>
				true ===
				api.readDefine( mainFile( api ), tailwindConst( api ) ),
		},
		{
			key: 'hmr',
			label: 'HMR (BrowserSync live reload)',
			category: 'Developer Tooling',
			defaultOn: true,
			description:
				'Live reload in watch mode. Toggling flips ENABLE_HMR in .env.local, which webpack (BrowserSync server) and PHP (client enqueue) both honour. Default on; deps stay installed.',
			onEnable: ( api ) =>
				api.setEnv( '.env.local', 'ENABLE_HMR', 'true' ),
			onDisable: ( api ) =>
				api.setEnv( '.env.local', 'ENABLE_HMR', 'false' ),
			detect: ( api ) => {
				const value = api.readEnv( '.env.local', 'ENABLE_HMR' );
				return (
					null === value ||
					! [ 'false', '0', 'no', 'off' ].includes(
						value.toLowerCase()
					)
				);
			},
		},
	],

	// Keep/remove capabilities. Cron and blocks also clean regions in Core files.
	examples: {
		marker: 'wp:example',
		groups: [
			// Content modeling.
			// The example taxonomies attach to the example post types, so removing
			// post types also strips that link from the kept taxonomies.
			capability(
				'post-types',
				'Post Types (linked to Taxonomies)',
				'Content',
				{
					module: 'PostTypes',
					strip: [
						'inc/Modules/Taxonomies/ExampleTaxonomy.php',
						'inc/Modules/Taxonomies/ExampleTaxonomyTwo.php',
						'tests/phpunit/Integration/TaxonomiesTest.php',
					],
				}
			),
			// The example post types list the example taxonomies as supported, so
			// removing taxonomies also strips that link from the kept post types.
			capability(
				'taxonomies',
				'Taxonomies (linked to Post Types)',
				'Content',
				{
					module: 'Taxonomies',
					strip: [
						'inc/Modules/PostTypes/ExamplePostType.php',
						'inc/Modules/PostTypes/ExamplePostTypeTwo.php',
						'tests/phpunit/Integration/PostTypesTest.php',
					],
				}
			),

			// Editor & Front-end.
			capability( 'blocks', 'Blocks', 'Editor & Front-end', {
				module: 'Blocks',
				strip: [ 'inc/Core/Assets.php' ],
				remove: [
					'src/blocks/example-*',
					'templates/block-templates/example-*.php',
				],
			} ),
			capability( 'shortcodes', 'Shortcodes', 'Editor & Front-end', {
				module: 'Shortcodes',
			} ),

			// APIs & Automation.
			capability( 'rest', 'REST Controllers', 'APIs & Automation', {
				module: 'REST',
			} ),
			capability( 'cli', 'WP-CLI Commands', 'APIs & Automation', {
				module: 'CLI',
			} ),
			capability( 'cron', 'Cron Jobs', 'APIs & Automation', {
				module: 'Cron',
				strip: [
					'inc/Core/PluginSetup.php',
					'uninstall.php',
					'tests/phpunit/Integration/UninstallTest.php',
				],
			} ),

			// Admin.
			capability( 'settings', 'Settings Pages', 'Admin', {
				module: 'Settings',
				strip: [
					'uninstall.php',
					'tests/phpunit/Integration/UninstallTest.php',
				],
			} ),
			capability( 'admin', 'Admin Pages', 'Admin', { module: 'Admin' } ),
			capability( 'roles', 'User Roles', 'Admin', {
				module: 'Roles',
				strip: [
					'uninstall.php',
					'tests/phpunit/Integration/UninstallTest.php',
				],
			} ),

			// Utilities: usage examples for the wp-primitives services. Logger is shown
			// in inc/Core/PluginSetup.php instead, so it survives any selection.
			capability( 'cache', 'Cache', 'Utilities', { module: 'Cache' } ),
			capability( 'transients', 'Transients', 'Utilities', {
				module: 'Transients',
			} ),

			// Developer Tooling: one CI caller that hands lint, test and build to the
			// wp-ci.yml orchestrator in rtCamp/wp-shared-workflows. For per-check
			// callers, use `npx wp-tooling add ci/<check>`.
			workflow(
				'test-measure',
				'CI: Test & Measure (all checks)',
				'test-measure.yml'
			),
		],
	},

	// The engine runs this on first setup only. Setup deletes `project-docs/`, so a
	// project that lost its `.wp-scaffold.json` skips it too and keeps its own files.
	cleanup: fs.existsSync( path.join( __dirname, '../project-docs' ) )
		? {
				replace: PROJECT_DOCS.map( ( file ) => ( {
					from: `project-docs/${ file }`,
					to: file,
				} ) ),
				unset: [
					{
						file: 'package.json',
						keys: [ 'homepage', 'repository', 'bugs' ],
					},
				],
				targets: [ 'project-docs', ...SKELETON_FILES ],
			}
		: {},

	docsUrl:
		'https://github.com/rtCamp/plugin-elementary/blob/main/docs/index.md',
	repoUrl: 'https://github.com/rtCamp/plugin-elementary',
};
