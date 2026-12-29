# Maintain the skeleton

The maintainer reference for changing the skeleton itself: what it owns versus its dependencies, how the init engine reads it, release validation, dependency updates, AI tooling parity and documentation publishing.

Use a disposable clone, outside the maintained checkout, for every init test, so its generated files cannot leak into this repository's tooling. Never personalize the maintained skeleton.

## What this repository owns

The skeleton is a consumer of three shared repositories. Fix a problem where it lives: a framework bug belongs in `wp-primitives`, an engine bug in `wp-tooling`, and a CI job bug in `wp-shared-workflows`. Missing upstream documentation belongs upstream too; do not grow a duplicate manual here.

| Concern | Owner | In this repo |
| --- | --- | --- |
| Registration system, `Abstract*` classes, loaders, utilities | [`rtcamp/wp-primitives`](https://github.com/rtCamp/wp-primitives) | Consumed through `vendor/`. `inc/Core/*` are thin subclasses. |
| PHP review rules (`primitives-php.instructions.md`) | `wp-primitives` | Generated into `.github/instructions/` by `npm run sync-ai`. Never edit the generated copy. |
| Plugin structure rules (`structure.instructions.md`), `AGENTS.md` | This repo | Edit here. |
| Init engine, scaffold catalogue, release scripts, Git hooks | [`@rtcamp/wp-tooling`](https://github.com/rtCamp/wp-tooling) | `bin/init.js` wraps the engine; `bin/scaffold.config.js` configures it. |
| PHPCS / PHPStan / ESLint / Stylelint rules | `rtcamp/wp-phpcs`, `rtcamp/wp-phpstan`, `@rtcamp/eslint-config`, `@rtcamp/stylelint-config` (all from wp-tooling) | `phpcs.xml.dist`, `phpstan.neon.dist`, `eslint.config.mjs`, `.stylelintrc.json` extend them. |
| CI jobs | [`rtCamp/wp-shared-workflows`](https://github.com/rtCamp/wp-shared-workflows) | `.github/workflows/test-measure.yml` is a thin caller pinned to a ref. |
| Documentation site builder | [`rtCamp/action-docusaurus-build`](https://github.com/rtCamp/action-docusaurus-build) | `.github/workflows/documentation.yml` calls it (skeleton only; init removes it from generated plugins). |
| Examples, modules, asset pipeline, tests, docs | This repo | Everything else. |

## How init reads this repository

[`bin/scaffold.config.js`](../../bin/scaffold.config.js) is the contract between the skeleton and the init engine. It declares:

- **`source`**: the placeholder identity (`Project Name`, `Project_Name\Features`, `rtcamp/plugin-elementary`) the engine search-replaces. The engine never rewrites files under `bin/`, so placeholders there are safe.
- **`versionFiles`**: where the version is written (main-file header, `package.json`).
- **`cleanup`**: what first setup replaces and removes (see [Project docs](#project-docs)).
- **`examples.groups`**: one entry per example set, built with `capability( key, label, category, { module, strip, remove, tests } )`, plus one `workflow()` entry for the CI caller.
- **`features`**: the toggleable features (`tailwind` and `hmr`).

### Markers

A removable region is wrapped in a marker pair in any file listed in that capability's `strip` array (`inc/Main.php` is always included):

```php
// wp:example:cron
Modules\Cron::class,
// wp:example:cron:end
```

On removal the engine deletes the region; on keep it deletes only the two marker lines. Current marked files are `inc/Main.php` (every set), `inc/Core/Assets.php` (`blocks`: the `STATIC_BLOCKS` entries), `inc/Core/PluginSetup.php` (`cron`: the `use` import and the unschedule call), the example taxonomies and their test (`post-types`: the link to the example post types), the example post types and their test (`taxonomies`: the link to the example taxonomies), and `uninstall.php` with `tests/phpunit/Integration/UninstallTest.php` (`settings`, `roles` and `cron`: the stored options, the role and the scheduled event). CI workflows use `wp:ci:<key>`.

Rules that keep init working for every downstream project:

- Keep marker pairs balanced and on their own lines. A broken pair breaks removal for everyone.
- End new markers with a full stop (`// wp:example:<key>.`) so PHPCS accepts them. Init still recognises them.
- Inside an array, keep one comment line outside the markers, so the array still passes PHPCS when init empties it.
- To wrap a whole method, put the markers inside docblocks: the opener as the first line of that method's docblock, and the closer as the first line of the next method's docblock (see `tests/phpunit/Integration/PostTypesTest.php`). A `//` marker line between methods breaks `Squiz.WhiteSpace.FunctionSpacing`, either in the source or after init. If you reorder the methods, move the closer too.
- A capability's footprint must be complete: module file, class folder, test file, and every coupled region. Anything left behind references deleted classes.
- Markers are consumed by the first run, so removal is one-shot by design.

### Project docs

First setup replaces the skeleton's README, changelog, docs index, init guide and AI instructions with versions written for the new plugin, and removes the files that only maintain the skeleton. `cleanup` in `bin/scaffold.config.js` lists both. It runs on first setup only, so a later init can't touch a project's own files.

- `project-docs/` holds the new versions, at the path each one moves to. Its relative links work only from that path. It sits outside `bin/` and `.claude/`, which init skips when it fills in the plugin's name.
- Link to the skeleton as `rtCamp/plugin-elementary`, with a capital C. Init replaces the lowercase Composer package name with the new plugin's package.
- To add a file, put it in `project-docs/` and list it in `PROJECT_DOCS`. To drop a skeleton-only file from new plugins, list it in `SKELETON_FILES`. If nothing links to it, also add it to `.gitattributes`.
- Everything else ships as it is. A guide that stays, such as `docs/local-development.md`, must not link to a file that init removes.
- A `##` section that `AGENTS.md` or `.github/copilot-instructions.md` shares with its project version must have the same text in both.

`tests/js/starter-files.test.js` sets up a throwaway copy with the real engine and checks all of this. CI runs it only when a JS or workflow file changes, so run `npm run test:js` yourself after editing docs.

### Add an example set

1. Add the module (`inc/Modules/<Module>.php`, extending `AbstractModule`) and its example class(es) in `inc/Modules/<Module>/`.
2. Add `tests/phpunit/Integration/<Module>Test.php`.
3. Add the module to `Main::CLASSES` inside a `// wp:example:<key>` pair, and wrap any other coupled code in the same pair.
4. Add `capability( '<key>', '<Label>', '<Category>', { module: '<Module>', strip: [ ... ] } )` to `examples.groups`.
5. Update [features.md](../features.md#supplied-examples), [initialization.md](../initialization.md#capability-keys), the README summary, the capability table in `.claude/skills/init/SKILL.md`, and `.github/prompts/init.prompt.md`.
6. Validate removal and keep in a disposable clone (see below).

### Add an optional feature

Declare it in `features` (inline, or as a module in `bin/features/` for anything large). Use `apply.files` for files copied from `bin/features/`, `apply.devDependencies` / `apply.scripts` for manifest changes, and paired `onEnable` / `onDisable` hooks plus `detect` for anything else. Disabling must reverse enabling exactly. Document it in [features.md](../features.md#optional-development-features) and [initialization.md](../initialization.md#optional-dependencies).

## Release validation

Record `git rev-parse HEAD`, Node and PHP versions, the framework revision in `composer.lock`, and the tooling revision in `package-lock.json`.

1. Follow [Getting Started](../getting-started.md) in a fresh clone with a fresh dependency install from the declared sources. Do not substitute a local engine.
2. Run interactive init and a separate non-interactive setup. Check identity, kept sets, `.wp-scaffold.json`, and the Git decision.
3. Exercise each example-set removal in a fresh clone. Check deleted files and the remaining registration, then run `composer dump-autoload` and `php -l` on touched files before loading WordPress. The engine's own output (renamed, removed, toggled) is the primary signal; do not diff `inc/` by hand.
4. Enable and disable each optional feature. Install the changed declarations before checking Tailwind output.
5. Start WordPress, activate the plugin, build, and confirm a source edit on the frontend and in the editor.
6. Follow the [scaffolding example](../scaffolding.md) and the [manual examples](../../DEVELOPMENT.md). Verify paths, registration, behaviour and focused tests.
7. Run the [checks](#checks) and build the documentation (see [Documentation publishing](#documentation-publishing)).

If a route cannot be exercised, report the missing prerequisite and the affected step. Do not describe an untested path as verified.

### Checks

Use the commands in [Local development](../local-development.md#check-a-change). Record pre-existing failures separately from regressions.

### Record validation results

Put journey and link-check results in the pull request description or release hand-off: the date, skeleton commit (and any uncommitted changes), dependency revisions, Node/PHP versions, environment and local overrides. Record one row per route, init mode, removal or feature selection, scaffold or manual example, build and check: the command, the expected result, the actual result, and **pass / fail / blocked** with evidence.

## Releasing the skeleton

Releases of the skeleton itself are cut by [release-please](https://github.com/googleapis/release-please) (`.github/workflows/release-starter.yml`), from the config and manifest in `.github/release-starter/`. Init cleanup removes the workflow and that folder, so projects made from the skeleton don't inherit them; projects release by hand with `npm run release:bump`, `npm run release:changelog` and `npm run release:zip`.

1. Pull requests are squash-merged, so each PR title becomes one Conventional Commit on `main`. release-please reads those subjects and keeps a release pull request open that bumps the version in `package.json`, `package-lock.json` and the plugin header in `project-name-features.php` (between the `x-release-please-start-version` and `x-release-please-end` lines), and writes the next `CHANGELOG.md` section.
2. The title's type decides the version: `fix:` is a patch, `feat:` a minor, and `feat!:` (or a `BREAKING CHANGE:` footer) a major. Anything that changes what init generates, renames a script or a file a project relies on, or raises a minimum version is a `feat!:`. `docs:`, `test:`, `ci:`, `chore:` and `refactor:` cut no release. Dependabot pull requests are prefixed `build` (see `.github/dependabot.yml`), which lists them under Changed and makes them releasable: `composer create-project` installs the latest tag, so a dependency fix only reaches new projects once it is released. Each merge only updates the open release pull request, so merge that when you want to release, for example after a batch of security updates.
3. When you want to release, run the [release validation](#release-validation) against the release pull request's branch, reword its entries if a title reads badly, then squash-merge it. release-please tags `vX.Y.Z` and publishes the GitHub release with that section as the notes.

The release pull request is opened with `GITHUB_TOKEN`, so GitHub starts no workflow runs on it, and the PR title check is not a required status check for that reason. A GitHub App token in the workflow would give the release pull request its own runs. Never push a `v*` tag or edit `.github/release-starter/manifest.json` by hand.

`PROJECT_NAME_FEATURES_VERSION` stays at `1.0.0` on purpose. Init rewrites the header and `package.json` to a new project's version but not the constant, so a starter release that moved it would give every new project a constant that disagrees with its header.

## Dependency updates

| Dependency | Where it is declared | When bumping |
| --- | --- | --- |
| `rtcamp/wp-primitives` | `composer.json` (`^2.0`), `composer.lock` | Run `composer update rtcamp/wp-primitives -W`, then `npm run sync-ai` to refresh the generated instructions. Update every pinned docs link (`grep -rn "wp-primitives/blob/v" README.md DEVELOPMENT.md docs project-docs`) to the new tag, and review the framework's changelog for anything the examples or docs must follow. |
| `@rtcamp/wp-tooling`, lint configs | `package.json` (`^` ranges on the npm registry), `package-lock.json` | Run `npm update @rtcamp/wp-tooling` (and the configs) to move the lock, then re-run init and scaffold validation. |
| `webpack-dev-server` | `package.json` (`6.0.0` in `devDependencies`, and `overrides` pointing at it) | Pinned below 6.1.0, whose client compares the dev server's combined hash from the two `--experimental-modules` compilers strictly against the page's own hash, so the block editor reloads in a loop under `npm start`. The `overrides` entry alone would nest the pin under `@wordpress/scripts`, where `webpack-cli` cannot find it, so both lines stay. Remove both once a release after 6.1.0 handles multi-compiler hashes, then check that an edit to a block's `edit.jsx` hot-applies without a reload. |
| Coding standards | `composer.json` (`rtcamp/wp-phpcs`, `rtcamp/wp-phpstan`) | `composer update rtcamp/wp-phpcs rtcamp/wp-phpstan`; fix or baseline new findings in a separate commit. |
| Shared CI | `.github/workflows/test-measure.yml` (`@v1`) | `@v1` moves to compatible v1.x releases on its own. For a new major version, move the ref and check the input names against the new `wp-ci.yml`. |
| `@wordpress/*` editor packages, `react`, `react-dom` | `package.json` (exact pins), held by `ignore` in `.github/dependabot.yml` | Keep them on the versions the minimum WordPress ships ([6.9](https://github.com/WordPress/wordpress-develop/blob/6.9/package.json)), and move them when `Requires at least` moves. The JS tests import them from `node_modules`, so after a bump check that `npm ls @wordpress/blocks` lists one version, and run `npm run test:js`. |
| `@wordpress/theme` | `package.json` (`4.0.0`, dev dependency) | It is there only as the peer `@wordpress/stylelint-config` needs (`^3.0.0 \|\| ^4.0.0`), and is left out of the Dependabot `wordpress` group for that reason. `legacy-peer-deps` in `.npmrc` skips peers, so without this entry Stylelint loads the 2.3.0 the editor packages hoist and crashes reading its design tokens. The editor packages keep their own nested copies. Bump it together with `@wordpress/stylelint-config`, inside that package's peer range, and run `npm run lint:css`. |
| Docs builder | `.github/workflows/documentation.yml` (pinned SHA, skeleton only) | See [Documentation publishing](#documentation-publishing). |

Also keep the plugin header's `Tested up to` in step with the newest WordPress version in the CI matrix.

## Local dependency development

When deliberately testing an unreleased change to a shared package, use a separate disposable clone of the skeleton and a separate dependency checkout. Install the clone normally first and note the dependency entries you will override.

```bash
git clone https://github.com/rtCamp/wp-tooling.git '/absolute/path/to/wp-tooling'
git clone https://github.com/rtCamp/wp-primitives.git '/absolute/path/to/wp-primitives'
```

Check out and record the revision under test. The tooling override needs the source monorepo's `node-packages/` layout, not the `npm/*` distribution branches. Follow the [wp-tooling](https://github.com/rtCamp/wp-tooling) or [wp-primitives contributing guide](https://github.com/rtCamp/wp-primitives/blob/v2.0.0/CONTRIBUTING.md#development-setup) for that package's own setup and checks.

From the disposable clone, point only the declarations you need at the checkout:

```bash
npm pkg set 'devDependencies.@rtcamp/wp-tooling=file:/absolute/path/to/wp-tooling/node-packages/wp-tooling'
npm install --install-links     # copies the package so its peer dependencies resolve
```

For framework work, replace the framework entry in `composer.json`'s `repositories` with a `path` repository (`"url": "/absolute/path/to/wp-primitives", "options": { "symlink": false }`) and run `composer update rtcamp/wp-primitives -W`. The checkout's version must satisfy `^1.0`. Use the same pattern for `wp-tooling/composer-packages/phpcs` and `phpstan`; `symlink: false` is required for PHPStan to resolve its baseline.

When done, restore only the dependency source lines and regenerate the affected lockfile. Keep identity changes made by init. Never commit absolute paths or `file:` / `path` overrides, and recheck a clean install from the declared sources.

## Keeping AI tooling in step

- [`AGENTS.md`](../../AGENTS.md) is the canonical convention file. `CLAUDE.md` and `.github/copilot-instructions.md` only point to it.
- `init` and `scaffold` exist twice, as Claude skills (`.claude/skills/<name>/SKILL.md`) and Copilot prompts (`.github/prompts/<name>.prompt.md`). A behaviour change to one must land in the other in the same pull request.
- `.claude/skills/setup/` is a generic bootstrap skill shipped with `wp-tooling`; it has no Copilot counterpart and is not a personalization path.
- Skill eval cases live in `.claude/skills/<name>/evals/evals.json`. Update the expectations when a skill's behaviour changes.
- Skills must follow the base guardrails in `AGENTS.md` (no history- or remote-affecting Git, package managers only with consent, local graph refresh only).

## Documentation publishing

Markdown under `docs/` is rendered by the shared [Docusaurus action](https://github.com/rtCamp/action-docusaurus-build) through `.github/workflows/documentation.yml`. `README.md`, `DEVELOPMENT.md` and `CONTRIBUTING.md` stay GitHub pages linked from the site. No Docusaurus dependencies or generated site files belong in this repository. The workflow is skeleton-only: init removes it on first setup and `.gitattributes` export-ignores it, so generated plugins never get it.

- The workflow's `sidebar` input sets the main navigation order; pages need no front matter. `docs/internal/` is reached through Contributing and stays out of the sidebar.
- Pull requests against `main` build only. Pushes and manual runs on that branch also deploy to GitHub Pages. Maintainers set **Settings → Pages → Source** to **GitHub Actions** and allow the branch in the `github-pages` environment; no custom token is needed.
- Keep the action pinned to a reviewed SHA, and test the site with a new SHA before moving it. Change the branch name and its triggers together when the supported branch changes.

To build locally, clone the builder separately and run its CLI:

```bash
node /path/to/action-docusaurus-build/cli.mjs build \
  --source /path/to/plugin-elementary \
  --repository rtCamp/plugin-elementary \
  --out-dir /tmp/plugin-elementary-docs
```

The builder fails on broken internal links and missing repository files. Also check external links, anchors and the root Markdown pages, which it does not fully cover. Update incoming links whenever a page moves.

## Knowledge graph

See [knowledge-graph.md](knowledge-graph.md). In short: contributors refresh their local copy with `graphify update .` and never commit it; the committed cross-repo baseline is rebuilt by a maintainer.

## Temporary procedures

Status recorded on **2026-09-25** for skeleton `e49d4f3`, framework `v1.0.1` (`87774ee`) and tooling `18d003c`. Recheck against the revisions being validated.

None at the moment.

## Known gaps

Keep implementation follow-ups out of documentation pull requests; record each with a reproduction and revision when it is picked up.

- **Scaffold wiring target:** `wp/rest` suggests `inc/Modules/Rest.php`, but this skeleton's module is `REST.php`, which is a different file on case-sensitive filesystems. Keep the uppercase name (it matches WordPress acronym style and the framework's `AbstractRESTController`); the skill adapts, and CLI users edit the existing file. Fix upstream in wp-tooling.
- **Block scaffolder:** `npm run create:block` writes meta blocks to `src/blocks/meta-blocks/`, which `Assets::STATIC_BLOCKS` cannot register.
