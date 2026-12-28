# Project Name Features documentation

Guides for developers working on this plugin. If you are new to it, start with [Local development](local-development.md).

| I want to… | Read |
| --- | --- |
| Run WordPress, check a change, build for delivery | [Local development](local-development.md) |
| Find the supplied infrastructure and examples | [Included features](features.md) |
| Generate one feature with the CLI or AI | [Scaffolding](scaffolding.md) |
| Add blocks, scripts or styles | [Blocks and assets](blocks-and-assets.md) |
| Extend the plugin by hand | [Development guide](../DEVELOPMENT.md) |
| Rename the plugin or turn a feature on or off | [Manage the plugin](initialization.md) |
| Set up live reload and block HMR | [Live reload](hmr.md) |
| Use Tailwind CSS | [Tailwind](tailwind.md) |

## How the pieces fit

The plugin was created from [plugin-elementary](https://github.com/rtCamp/plugin-elementary) and uses shared rtCamp libraries. It owns its structure, features, build and checks. The libraries own the reusable behaviour.

| Piece | What it provides | Where it is documented |
| --- | --- | --- |
| This plugin | Plugin layout, `Main::CLASSES`, modules, feature classes, asset pipeline, tests, CI caller | These guides |
| [`rtcamp/wp-primitives`](https://github.com/rtCamp/wp-primitives/blob/v2.0.0/docs/index.md) | `Registrable` + `Loader` + `Container`, the `Abstract*` base classes, asset/component/template loaders, `Cache`, `Transients`, `Encryptor`, `Logger` | Framework docs (linked from each guide) |
| [`@rtcamp/wp-tooling`](https://github.com/rtCamp/wp-tooling/blob/main/node-packages/wp-tooling/README.md) | `npm run init` engine, `npx wp-tooling add` scaffolds, shared ESLint/Stylelint configs, release scripts | wp-tooling docs |
| [`rtCamp/wp-shared-workflows`](https://github.com/rtCamp/wp-shared-workflows) | Reusable lint, test and build workflows | wp-shared-workflows docs |

## Command reference

| Task | Command |
| --- | --- |
| Start / stop WordPress | `npm run wp-env start` / `npm run wp-env stop` |
| Watch and build assets | `npm start` / `npm run build:prod` |
| Generate a feature (AI) | `/scaffold <description>` |
| Preview a feature (CLI) | `npx wp-tooling add wp/<kind> ... --dry-run` |
| Check identity and feature state | `npm run init -- --list` |
| Run PHP tests | `npm run test:php` |
| Run PHP checks | `composer lint && composer phpstan` |
| Run JS and CSS checks | `npm run lint:js && npm run lint:css && npm run test:js` |
