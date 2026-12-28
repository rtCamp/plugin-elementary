# Project Name Features

The WordPress features plugin for Project Name. It holds the site's backend functionality, such as post types, blocks, REST endpoints and settings, so the theme only has to handle presentation.

## Requirements

- WordPress 6.9+ and PHP 8.2+
- Composer 2, and Node 24 (see [`.nvmrc`](.nvmrc))
- Docker, for the local site and the PHP tests

## Run it locally

Clone the repository into a folder named `project-name-features`, then run:

```bash
composer install
npm install
npm run wp-env start
npm run build:dev
```

Open <http://localhost:8888/wp-admin/> and log in with `admin` / `password`. The plugin is already active.

[Local development](docs/local-development.md) covers watchers, tests, code checks and release builds.

## Guides

| I want to… | Read |
| --- | --- |
| Run WordPress, check a change, build for delivery | [Local development](docs/local-development.md) |
| Find the plugin's infrastructure and examples | [Included features](docs/features.md) |
| Generate a feature with the CLI or AI | [Scaffolding](docs/scaffolding.md) |
| Add a feature by hand | [Development guide](DEVELOPMENT.md) |
| Add blocks, scripts or styles | [Blocks and assets](docs/blocks-and-assets.md) |
| Rename the plugin or turn a feature on or off | [Manage the plugin](docs/initialization.md) |

The full index is [docs/index.md](docs/index.md). Conventions for people and AI assistants are in [AGENTS.md](AGENTS.md).

## Folder structure

```
project-name-features.php   # entry: constants → Autoloader::autoload() → Main::get_instance()
uninstall.php               # deletes the plugin's stored data when it is uninstalled
inc/                        # PSR-4 root: Project_Name\Features\ → inc/
├── Main.php                # Main::CLASSES, the list of everything the plugin loads
├── Core/                   # always loaded: assets, setup, templates, components, logging, encryption
├── Helpers/                # stateless static utilities
└── Modules/                # one module per feature domain, with its classes in the matching subfolder
src/{blocks,css,js}/        # editable sources, built into assets/build/
templates/                  # PHP templates a theme can override
tests/{php,js}/             # PHPUnit and Jest tests
bin/                        # setup and scaffolding scripts
docs/                       # developer guides
vendor/rtcamp/wp-primitives/ # the framework, installed by Composer (never edit)
```

## Credits

Created from rtCamp's [plugin-elementary](https://github.com/rtCamp/plugin-elementary) skeleton.

## License

[GPL-2.0-or-later](LICENSE.md)
