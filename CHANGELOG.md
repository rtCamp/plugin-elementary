# Changelog

All notable changes to this project are documented in this file. The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

<!-- In the skeleton, release-please writes each release below from the Conventional Commit pull request titles merged to main, so don't add entries under `## Unreleased` here. Projects made from the skeleton keep `## Unreleased` for `npm run release:changelog`. -->

## Unreleased

## [2.0.0](https://github.com/rtCamp/plugin-elementary/compare/v1.0.1...v2.0.0) (2026-12-29)


### ⚠ BREAKING CHANGES

* **test:** move JS tests from Jest to Vitest ([#97](https://github.com/rtCamp/plugin-elementary/issues/97))
* **init:** init replaces or removes more files, so new plugins no longer contain the skeleton's docs, knowledge graph or skill evals.
* ship uninstall cleanup and remove the legacy data loader ([#106](https://github.com/rtCamp/plugin-elementary/issues/106))

### Added

* **init:** replace the skeleton docs during setup ([#155](https://github.com/rtCamp/plugin-elementary/issues/155)) ([227b54f](https://github.com/rtCamp/plugin-elementary/commit/227b54ff9bbc1e004257198106f205174eae2ef3))
* ship uninstall cleanup and remove the legacy data loader ([#106](https://github.com/rtCamp/plugin-elementary/issues/106)) ([a2ad561](https://github.com/rtCamp/plugin-elementary/commit/a2ad5615bde9c851f4358cb9b7f8d26fcd3090d9))


### Fixed

* **i18n:** include built JS strings in the POT and load script translations ([#98](https://github.com/rtCamp/plugin-elementary/issues/98)) ([f292c84](https://github.com/rtCamp/plugin-elementary/commit/f292c843f05152345619b568a2354b10fd5ea277))
* **init:** drop the docs workflow and starter descriptions ([#95](https://github.com/rtCamp/plugin-elementary/issues/95)) ([8efe090](https://github.com/rtCamp/plugin-elementary/commit/8efe0901f2bbdee0c5deafa0fbb039e3cee6ffcb))
* **init:** unlink example taxonomies when post-types is removed ([#82](https://github.com/rtCamp/plugin-elementary/issues/82)) ([8f68921](https://github.com/rtCamp/plugin-elementary/commit/8f68921c31149acdf888a855374cb584cc8c4344))
* **release:** ship src/components in the release zip ([#83](https://github.com/rtCamp/plugin-elementary/issues/83)) ([0ef1525](https://github.com/rtCamp/plugin-elementary/commit/0ef1525c932695ff33e7e6c970da507628532d51))
* **test:** derive the transient key length from the prefix ([#122](https://github.com/rtCamp/plugin-elementary/issues/122)) ([5ac0d5e](https://github.com/rtCamp/plugin-elementary/commit/5ac0d5ed2a3fb7e9bbdc9f307ab76c5867dba741))
* **test:** run multisite tests in wp-env and reuse a running test env ([#96](https://github.com/rtCamp/plugin-elementary/issues/96)) ([e9af097](https://github.com/rtCamp/plugin-elementary/commit/e9af09790cc7ad047d5b76f32fe8b82fbb387b5a))


### Changed

* **deps-dev:** adopt rtcamp/wp-phpcs 2 ([#107](https://github.com/rtCamp/plugin-elementary/issues/107)) ([ab254c6](https://github.com/rtCamp/plugin-elementary/commit/ab254c66b9c2b1c714e5fd4c6302b4d6acb1fa69))
* **deps-dev:** adopt rtcamp/wp-phpstan 2 and run PHPStan level 8 in CI ([#103](https://github.com/rtCamp/plugin-elementary/issues/103)) ([8370c3f](https://github.com/rtCamp/plugin-elementary/commit/8370c3f7314c91400affda1055eb449a8c94debf))
* **deps-dev:** bump @babel/core from 7.29.19 to 7.29.21 ([#127](https://github.com/rtCamp/plugin-elementary/issues/127)) ([87b1c33](https://github.com/rtCamp/plugin-elementary/commit/87b1c330b5e6df0ffb426c5b4f66693369d64256))
* **deps-dev:** bump @babel/core from 7.29.7 to 7.29.19 ([#88](https://github.com/rtCamp/plugin-elementary/issues/88)) ([e018895](https://github.com/rtCamp/plugin-elementary/commit/e0188951ec0e249067bbc276368f4cb915e22b32))
* **deps-dev:** bump @testing-library/jest-dom from 7.0.1 to 8.0.0 ([#159](https://github.com/rtCamp/plugin-elementary/issues/159)) ([29ef6a5](https://github.com/rtCamp/plugin-elementary/commit/29ef6a5218f38099654572795bb4dde68387289d))
* **deps-dev:** bump @vitejs/plugin-react from 6.3.0 to 6.4.0 ([#161](https://github.com/rtCamp/plugin-elementary/issues/161)) ([6f4fa07](https://github.com/rtCamp/plugin-elementary/commit/6f4fa07aa459ed401b73545a0f2e1165e580037f))
* **deps-dev:** bump @wordpress/babel-preset-default ([8f7ffc7](https://github.com/rtCamp/plugin-elementary/commit/8f7ffc7361eabb51576564660c650044c446cc39))
* **deps-dev:** bump @wordpress/babel-preset-default from 10.1.0 to 10.4.1 ([#146](https://github.com/rtCamp/plugin-elementary/issues/146)) ([8f7ffc7](https://github.com/rtCamp/plugin-elementary/commit/8f7ffc7361eabb51576564660c650044c446cc39))
* **deps-dev:** bump @wordpress/browserslist-config from 7.0.0 to 7.4.1 ([#130](https://github.com/rtCamp/plugin-elementary/issues/130)) ([7c1e230](https://github.com/rtCamp/plugin-elementary/commit/7c1e2309eb9cfc4f423f8d52c591d659a2000595))
* **deps-dev:** bump @wordpress/env from 12.3.0 to 12.4.1 ([#149](https://github.com/rtCamp/plugin-elementary/issues/149)) ([91daa0d](https://github.com/rtCamp/plugin-elementary/commit/91daa0d4e596a692e05fee315cf4509e161219e1))
* **deps-dev:** bump @wordpress/eslint-plugin from 27.0.0 to 30.0.1 ([#128](https://github.com/rtCamp/plugin-elementary/issues/128)) ([5a3d2ae](https://github.com/rtCamp/plugin-elementary/commit/5a3d2ae2d2bcacad9a2a596dab8f1d91a902c381))
* **deps-dev:** bump @wordpress/theme from 4.0.0 to 5.2.1 ([#150](https://github.com/rtCamp/plugin-elementary/issues/150)) ([86309d2](https://github.com/rtCamp/plugin-elementary/commit/86309d2b5ddcfea7b596b77d0b064f08bc6c9e18))
* **deps-dev:** bump browserslist from 4.29.2 to 4.29.6 ([#89](https://github.com/rtCamp/plugin-elementary/issues/89)) ([0bc21f2](https://github.com/rtCamp/plugin-elementary/commit/0bc21f20bad520abb9d7d3c26e019295544cb7d1))
* **deps-dev:** bump browserslist from 4.29.6 to 4.30.0 ([#153](https://github.com/rtCamp/plugin-elementary/issues/153)) ([bf354f2](https://github.com/rtCamp/plugin-elementary/commit/bf354f2755e99e876ce3197ecec8168f750e2d02))
* **deps-dev:** bump cross-spawn from 7.0.6 to 7.1.2 ([#109](https://github.com/rtCamp/plugin-elementary/issues/109)) ([9273993](https://github.com/rtCamp/plugin-elementary/commit/927399390266db6cd47af2c7847767f901d06d43))
* **deps-dev:** bump eslint-import-resolver-typescript ([f537c1b](https://github.com/rtCamp/plugin-elementary/commit/f537c1b4bee5eba6be0cee0b88cd24c92c577671))
* **deps-dev:** bump eslint-import-resolver-typescript from 4.4.5 to 4.4.6 ([#144](https://github.com/rtCamp/plugin-elementary/issues/144)) ([f537c1b](https://github.com/rtCamp/plugin-elementary/commit/f537c1b4bee5eba6be0cee0b88cd24c92c577671))
* **deps-dev:** bump eslint-plugin-jest from 29.17.5 to 29.18.2 ([#145](https://github.com/rtCamp/plugin-elementary/issues/145)) ([304406b](https://github.com/rtCamp/plugin-elementary/commit/304406bd452f004bd7dccd90b6cc93641ffdca67))
* **deps-dev:** bump eslint-plugin-jest from 29.18.2 to 29.18.15 ([#152](https://github.com/rtCamp/plugin-elementary/issues/152)) ([fc49293](https://github.com/rtCamp/plugin-elementary/commit/fc4929301cd635677fb35fcf75253d55ec1305d9))
* **deps-dev:** bump jsdom from 31.0.1 to 31.3.0 ([#160](https://github.com/rtCamp/plugin-elementary/issues/160)) ([535a2ee](https://github.com/rtCamp/plugin-elementary/commit/535a2ee142aa7250f5af7a0f820b779f2fc1e947))
* **deps-dev:** bump lint-staged from 17.6.2 to 17.7.1 ([#148](https://github.com/rtCamp/plugin-elementary/issues/148)) ([fd894a4](https://github.com/rtCamp/plugin-elementary/commit/fd894a41c6ab50047be613556e0f6541a1425b4f))
* **deps-dev:** bump phpstan/extension-installer from 1.4.3 to 1.4.4 ([#114](https://github.com/rtCamp/plugin-elementary/issues/114)) ([fb1056c](https://github.com/rtCamp/plugin-elementary/commit/fb1056c56b69de5edfe3988495b78fbbaa7b16da))
* **deps-dev:** bump phpstan/phpstan-deprecation-rules ([7763f86](https://github.com/rtCamp/plugin-elementary/commit/7763f86e12d69658916914b1c87534c893966d10))
* **deps-dev:** bump phpstan/phpstan-deprecation-rules from 2.0.5 to 2.0.7 ([#115](https://github.com/rtCamp/plugin-elementary/issues/115)) ([7763f86](https://github.com/rtCamp/plugin-elementary/commit/7763f86e12d69658916914b1c87534c893966d10))
* **deps-dev:** bump phpstan/phpstan-phpunit from 2.1.1 to 2.1.11 ([#120](https://github.com/rtCamp/plugin-elementary/issues/120)) ([65581c1](https://github.com/rtCamp/plugin-elementary/commit/65581c1bcf39fb399d2c64268a567ccdf855cfbf))
* **deps-dev:** bump terser from 5.51.2 to 5.51.4 ([#110](https://github.com/rtCamp/plugin-elementary/issues/110)) ([af0e166](https://github.com/rtCamp/plugin-elementary/commit/af0e166a0f5fafd9d972c99b96fb7d59475f40e0))
* **deps-dev:** bump the vitest group with 2 updates ([#157](https://github.com/rtCamp/plugin-elementary/issues/157)) ([1311426](https://github.com/rtCamp/plugin-elementary/commit/1311426d0d5fe4a563058748d10bd24d519d4a05))
* **deps-dev:** bump vite from 8.3.8 to 8.4.6 ([#158](https://github.com/rtCamp/plugin-elementary/issues/158)) ([b833b4a](https://github.com/rtCamp/plugin-elementary/commit/b833b4aaccb6113a46b0df0bbdf8df89491175f0))
* **deps-dev:** bump webpack-dev-server from 6.0.0 to 6.4.1 ([#132](https://github.com/rtCamp/plugin-elementary/issues/132)) ([439e3d9](https://github.com/rtCamp/plugin-elementary/commit/439e3d974bd088b4c7bd6f62b3aa254da6d52d90))
* **deps-dev:** bump wp-phpunit/wp-phpunit from 7.1.3 to 7.2.0 ([#121](https://github.com/rtCamp/plugin-elementary/issues/121)) ([bb68ded](https://github.com/rtCamp/plugin-elementary/commit/bb68dedf9295ac38b7b70f1144420791c20bc95e))
* **deps-dev:** move to @rtcamp/eslint-config 2 and its Jest entry ([#84](https://github.com/rtCamp/plugin-elementary/issues/84)) ([2deec1a](https://github.com/rtCamp/plugin-elementary/commit/2deec1a9e9ce6f436a831845d3b3a5a9ffa5d218))
* **deps:** bump actions/upload-pages-artifact from 5.0.0 to 5.0.1 ([#142](https://github.com/rtCamp/plugin-elementary/issues/142)) ([0a1047f](https://github.com/rtCamp/plugin-elementary/commit/0a1047f6accd198889ebb7a11466afcb0863ab0f))
* **deps:** bump amannn/action-semantic-pull-request ([2918ecf](https://github.com/rtCamp/plugin-elementary/commit/2918ecf5b6b0db0f3695655ff0eff3fed1c4a5e0))
* **deps:** bump amannn/action-semantic-pull-request from 6.1.1 to 6.1.4 ([#104](https://github.com/rtCamp/plugin-elementary/issues/104)) ([2918ecf](https://github.com/rtCamp/plugin-elementary/commit/2918ecf5b6b0db0f3695655ff0eff3fed1c4a5e0))
* **deps:** bump googleapis/release-please-action from 5.0.0 to 5.0.3 ([#119](https://github.com/rtCamp/plugin-elementary/issues/119)) ([5fdb536](https://github.com/rtCamp/plugin-elementary/commit/5fdb536a9c9f5f117bb11efd1e8b8da57c747b75))
* **deps:** bump googleapis/release-please-action from 5.0.3 to 5.0.4 ([#143](https://github.com/rtCamp/plugin-elementary/issues/143)) ([4b50a8d](https://github.com/rtCamp/plugin-elementary/commit/4b50a8d3af2b9d915adcea51517b2aa89f1033cc))
* **deps:** bump postcss-selector-parser ([#137](https://github.com/rtCamp/plugin-elementary/issues/137)) ([79f68ec](https://github.com/rtCamp/plugin-elementary/commit/79f68ecd571de89ea7f026bc7f7f524f79156ac7))
* **deps:** match package versions with theme-elementary and WordPress 6.9 ([#138](https://github.com/rtCamp/plugin-elementary/issues/138)) ([447a40b](https://github.com/rtCamp/plugin-elementary/commit/447a40b3ec3abe149e962dd626041682c327c50f))
* require WordPress 6.9 or newer ([#136](https://github.com/rtCamp/plugin-elementary/issues/136)) ([11d7251](https://github.com/rtCamp/plugin-elementary/commit/11d72516042636508253cc56614e46c81f4b0521))
* **test:** move JS tests from Jest to Vitest ([#97](https://github.com/rtCamp/plugin-elementary/issues/97)) ([b5ca28d](https://github.com/rtCamp/plugin-elementary/commit/b5ca28d9b6b8815573394c24327040053e8b3cb7))

## [1.0.1](https://github.com/rtCamp/plugin-elementary/compare/v1.0.0...v1.0.1) (2026-11-12)


### Fixed

* **ci:** separate file and project lint commands ([#65](https://github.com/rtCamp/plugin-elementary/issues/65)) ([2c4c7b9](https://github.com/rtCamp/plugin-elementary/commit/2c4c7b92f149a23b267f6e881a536f6d68b69e64))
* **deps:** override isomorphic-git to 1.38.6 for two path-traversal advisories ([bbdd4a7](https://github.com/rtCamp/plugin-elementary/commit/bbdd4a7ed3d72b095e93117994865abc21bb9e1c))
* **deps:** pin webpack-dev-server to 6.0.0 to stop the block editor reload loop ([bbdd4a7](https://github.com/rtCamp/plugin-elementary/commit/bbdd4a7ed3d72b095e93117994865abc21bb9e1c))
* **deps:** require patched Node for CVE-2026-111497 ([#60](https://github.com/rtCamp/plugin-elementary/issues/60)) ([22532ef](https://github.com/rtCamp/plugin-elementary/commit/22532efe109ce4dd158d11e6d21698b6fd88f068))
* **deps:** update @wordpress/scripts to 37 and refresh stale npm overrides ([#77](https://github.com/rtCamp/plugin-elementary/issues/77)) ([d32154e](https://github.com/rtCamp/plugin-elementary/commit/d32154e0de0a2f58f195643c0236a0068de49c1d))
* **deps:** update dev dependencies with security advisories ([#74](https://github.com/rtCamp/plugin-elementary/issues/74)) ([c6e3bc5](https://github.com/rtCamp/plugin-elementary/commit/c6e3bc5906511069b70d798f3681c858b86489c5))


### Changed

* **deps-dev:** bump @eslint-community/eslint-plugin-eslint-comments ([694c48a](https://github.com/rtCamp/plugin-elementary/commit/694c48a829a9cbfe7a0bc3a8f2158daaf43d88b3))
* **deps-dev:** bump @eslint-community/eslint-plugin-eslint-comments from 4.7.2 to 4.8.1 ([#44](https://github.com/rtCamp/plugin-elementary/issues/44)) ([694c48a](https://github.com/rtCamp/plugin-elementary/commit/694c48a829a9cbfe7a0bc3a8f2158daaf43d88b3))
* **deps-dev:** bump @wordpress/babel-preset-default ([033374c](https://github.com/rtCamp/plugin-elementary/commit/033374ca2fd6a9a562667f824ef3c07910e1027d))
* **deps-dev:** bump @wordpress/babel-preset-default from 10.0.0 to 10.1.0 ([#71](https://github.com/rtCamp/plugin-elementary/issues/71)) ([033374c](https://github.com/rtCamp/plugin-elementary/commit/033374ca2fd6a9a562667f824ef3c07910e1027d))
* **deps-dev:** bump @wordpress/server-side-render from 7.0.0 to 7.1.0 ([#70](https://github.com/rtCamp/plugin-elementary/issues/70)) ([e5272c9](https://github.com/rtCamp/plugin-elementary/commit/e5272c9eb8ee0ab5d0e664b1c6ea32ccf6adb8b8))
* **deps-dev:** bump eslint from 10.5.0 to 10.14.0 ([#72](https://github.com/rtCamp/plugin-elementary/issues/72)) ([19c692a](https://github.com/rtCamp/plugin-elementary/commit/19c692a3da3a8cc0d71fcfc2427b738988c6cc06))
* **deps-dev:** bump eslint-import-resolver-typescript ([a1c78df](https://github.com/rtCamp/plugin-elementary/commit/a1c78dfe9b8910d2d7f7f1308cc4797b08ee3f12))
* **deps-dev:** bump eslint-import-resolver-typescript from 4.4.4 to 4.4.5 ([#47](https://github.com/rtCamp/plugin-elementary/issues/47)) ([a1c78df](https://github.com/rtCamp/plugin-elementary/commit/a1c78dfe9b8910d2d7f7f1308cc4797b08ee3f12))
* **deps-dev:** bump eslint-plugin-jest from 29.15.2 to 29.17.0 ([#67](https://github.com/rtCamp/plugin-elementary/issues/67)) ([5488f09](https://github.com/rtCamp/plugin-elementary/commit/5488f095cf753719dfa515cf09f35db088134a61))
* **deps-dev:** bump jest from 30.5.0 to 30.5.2 ([#42](https://github.com/rtCamp/plugin-elementary/issues/42)) ([aec9447](https://github.com/rtCamp/plugin-elementary/commit/aec9447c56fa9bd165a37fcb30ed96e69f1b1a2c))
* **deps-dev:** bump jest-environment-jsdom from 30.5.0 to 30.5.2 ([#46](https://github.com/rtCamp/plugin-elementary/issues/46)) ([00dd8a3](https://github.com/rtCamp/plugin-elementary/commit/00dd8a3bd21f575166e8791305f6d46ce52eb54c))
* **deps-dev:** bump phpstan/phpstan-phpunit from 2.0.21 to 2.1.1 ([#54](https://github.com/rtCamp/plugin-elementary/issues/54)) ([6fdeefa](https://github.com/rtCamp/plugin-elementary/commit/6fdeefa0d6e8507438b5caa4d429f3d6b1379191))
* **deps-dev:** bump wp-phpunit/wp-phpunit from 7.1.1 to 7.1.3 ([#62](https://github.com/rtCamp/plugin-elementary/issues/62)) ([c354c0e](https://github.com/rtCamp/plugin-elementary/commit/c354c0e7028598a052975665b01e555c02cc35a4))

## 1.0.0 - 2026-10-01

### Added

- Framework-service example modules demonstrating the shared wp-primitives engine.
- Conventional-commit git hook and `release:bump` / `release:changelog` / `release:zip` scripts, provided by `@rtcamp/wp-tooling`.
- Developer documentation: Getting Started, Initialization, Local development, Included features, Scaffolding, Blocks and assets, and Tailwind guides, published through a Docusaurus workflow.
- `CONTRIBUTING.md` and maintainer guidance under `docs/internal/`.
- A `.distignore`, so `release:zip` packs only the files the plugin ships.

### Changed

- **Renamed from `features-plugin-skeleton` to `plugin-elementary`** and moved to the
  `rtCamp/plugin-elementary` repository, aligning it with the sibling `theme-elementary`.
  The scaffold placeholder tokens (`Project_Name`, `project-name`) are unchanged. The
  Composer package is now `rtcamp/plugin-elementary`, matching the repository, and
  `npm run init` still replaces it with `rtcamp/<slug>-features`.
- Updated the shared engine dependency from `rtcamp/wp-framework` to `rtcamp/wp-primitives ^2.1`.
- Adopted the rtCamp shared coding standards from the common packages (PHPCS, PHPStan, ESLint, Stylelint).
- Rewrote `README.md` and `DEVELOPMENT.md` as entry points that link framework API detail to `rtcamp/wp-primitives`.
- Installs `@rtcamp/eslint-config`, `@rtcamp/stylelint-config` and `@rtcamp/wp-tooling` from the npm registry, and `rtcamp/wp-primitives`, `rtcamp/wp-phpcs` and `rtcamp/wp-phpstan` from Packagist, instead of git branches and VCS repositories.
- `@wordpress/scripts` 36. JS tests run through `wp-scripts test-unit-jest`, with `jest` and `jest-environment-jsdom` as direct dev dependencies.
- PHP tests run in their own wp-env environment (`.wp-env.tests.json`), so they never touch the development site.
- CI calls [rtCamp/wp-shared-workflows](https://github.com/rtCamp/wp-shared-workflows) at `@v1`.

### Removed

- The pilot-era quick start and internal-testing guides (superseded by the new guides and maintainer docs).

### Fixed

- `composer phpstan` works on a checkout without `node_modules`.

### Security

- Fixes every open npm and Composer security advisory in the plugin's dependencies.
