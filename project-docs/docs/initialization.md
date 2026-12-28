# Manage the plugin

The plugin has been set up. `npm run init` now opens manage mode, where you change the plugin's identity and turn optional features on or off. It is a thin wrapper ([`bin/init.js`](../bin/init.js)) around the init engine in `@rtcamp/wp-tooling`, configured by [`bin/scaffold.config.js`](../bin/scaffold.config.js).

Init rewrites files in place. Commit your work first, so you can review or undo its changes.

`.wp-scaffold.json` records the plugin's identity and features. Commit it, and don't edit it by hand. Without that file, `npm run init` runs first-time setup again and resets the version.

## Check the current state

```bash
npm run init -- --list                   # read-only status
npm run init -- --list --json            # one machine-readable line
npm run init -- --help                   # options for your installed engine
```

For JSON without npm's banner, run `node bin/init.js --list --json`.

## Change things later

### Name, version and prefixes

1. Run `npm run init` and choose **Edit project details**. You can change the name, version, text domain, package, namespace and prefixes. Init updates them across the source, config, tests and docs, and renames the main plugin file when the text domain changes.
2. If you changed the package or the namespace, run `composer update --lock` and `composer dump-autoload`.
3. If the main plugin file was renamed, activate the plugin again.

In Claude Code or GitHub Copilot, `/init` does the same.

### Optional features

| Key | What it does | Default |
| --- | --- | --- |
| `hmr` | Live reload in watch mode | On |
| `tailwind` | Tailwind CSS | Off |

```bash
npm run init -- --enable=tailwind --yes  # change one feature
npm run init -- --disable=hmr --yes
npm run init -- --features=hmr --yes     # set the exact enabled set
```

`--features` replaces the whole enabled set. `--enable` and `--disable` change one feature at a time. Do not combine them with `--features`.

- **HMR:** toggling only flips `ENABLE_HMR` in `.env.local`, a per-developer file. See [Live reload](hmr.md).
- **Tailwind:** enabling adds files and dependencies, so run `npm install` afterwards. See [Tailwind](tailwind.md).

### Example sets

Example sets were kept or removed during setup, and init can't add or remove them now. `npm run init -- --list` shows which ones the plugin still has.

- **To remove one,** delete `inc/Modules/<Module>.php`, the `inc/Modules/<Module>/` folder and `tests/php/<Module>Test.php`, then remove the module's line from `Main::CLASSES` in `inc/Main.php`. Search for the deleted class names to find any other use. For **Blocks**, also delete the `example-*` files in `src/blocks/` and `templates/block-templates/`, and their names in `Assets::STATIC_BLOCKS`.
- **To add functionality,** use [Scaffolding](scaffolding.md).

## Troubleshooting

| Symptom | Check and next action |
| --- | --- |
| `Could not load the init engine` | Dependencies are not installed. Run `npm install` from the plugin root. |
| `--name` or `--version` is ignored | Those flags are for first-time setup. Run `npm run init` without flags and choose **Edit project details**. |
| Feature enabled but package missing | Run `npm install`. |
| `init succeeded but sync-ai failed` | Run `composer install`, then `npm run sync-ai`. |
