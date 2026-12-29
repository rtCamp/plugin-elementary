# AGENTS.md: Plugin Elementary

This is the skeleton for WordPress plugins built on `rtcamp/wp-primitives`, which Strauss prefixes to `Project_Name\Features\Vendor\rtCamp\WPPrimitives` in the gitignored `vendor-prefixed/`. `Project Name`, `project-name` and `Project_Name` are placeholders that `npm run init` replaces, so never report one as an error.

Read what the task needs:

- **To write or review PHP,** read [primitives-php.instructions.md](.github/instructions/primitives-php.instructions.md) for the framework, security and test rules. `npm run sync-ai` copies it from `rtcamp/wp-primitives`, so don't edit it here.
- **To add or move a class,** read [structure.instructions.md](.github/instructions/structure.instructions.md).
- **To find a guide,** start at [docs/index.md](docs/index.md). [DEVELOPMENT.md](DEVELOPMENT.md) covers adding features by hand.
- **To maintain the skeleton,** read [CONTRIBUTING.md](CONTRIBUTING.md) and [docs/internal/](docs/internal/README.md).

## Commands

| Task | Command |
| --- | --- |
| Run PHP tests in `wp-env` | `npm run test:php` |
| Run JS tests | `npm run test:js` |
| Check PHP | `composer lint` and `composer phpstan` |
| Fix PHP formatting | `composer format` |
| Check JS and CSS | `npm run lint:js` and `npm run lint:css` |
| Build assets | `npm run build:dev` or `npm run build:prod` |
| Set up or manage the plugin | `npm run init` |
| Generate a feature | `npx wp-tooling add <category>/<slug>` |

Use PHP 8.2+ and Node 24. PHPCS and PHPStan must report no errors.

## Structure

`project-name-features.php` starts `inc/Main.php`, which loads the classes listed in `Main::CLASSES`.

- `inc/Core/`: classes that always load, such as `Assets`, `Templates` and `Logger`.
- `inc/Modules/<Domain>.php`: one `AbstractModule` per feature domain, such as `PostTypes` or `REST`. Its `get_classes()` lists the domain's classes. `CLI` is the exception. It loads only under WP-CLI and lists its commands in `CLI::get_commands()`.
- `inc/Modules/<Domain>/`: the domain's classes. Each one extends the matching framework abstract, or implements `Registrable` if there isn't one.
- `inc/Helpers/`: static utilities.
- `src/{blocks,css,js}/`: asset sources, built into `assets/build/`.
- `tests/php/<Domain>Test.php`: the PHPUnit tests for each domain.

`Example*` classes are demos that a project can delete, so never report one as missing.

To add a feature, use the `scaffold` skill or `npx wp-tooling add` instead of writing the class by hand. List the new class in its module's `get_classes()`. A new domain also needs its module in `Main::CLASSES`.

## Rules

- Write a failing test before the code. Never ship code without a test.
- Extend the framework abstracts, such as `AbstractPostType` and `AbstractRESTController`. Don't call `register_post_type()`, `register_rest_route()` or `add_menu_page()` yourself.
- Hook into WordPress from a `Registrable` class. Add `Shareable` only when other code fetches the instance with `get_shared()`. Only `Main` is a `Singleton`.
- Escape output, sanitize input and use `$wpdb->prepare()`. Check a nonce and `current_user_can()` before you change data. Give every REST route a real `permission_callback`.
- Start every PHP file with `declare( strict_types = 1 );`. Use full types, `@package` and `@since`, and `static::` instead of `self::`. Match the namespace to the folder and the file name to the class.
- Prefer WordPress and `@wordpress/*` APIs over custom code. Never edit WordPress core, `vendor/` or `vendor-prefixed/`.
- Write prose in British English and code in American English (`color`, `optimize`).
- `init` and `scaffold` exist as Claude skills in `.claude/skills/` and as Copilot prompts in `.github/prompts/`. When you change one, change the other.

## Knowledge graph

`graphify-out/graph.json` is a code graph of this plugin, `wp-tooling`, `wp-primitives` and `wp-shared-workflows`.

- Before you open files to find where something lives or how the repositories connect, run `graphify query "<question>"`. Read the source before you copy or change it.
- If `graphify` isn't installed, offer to run `scripts/graphify/install.sh`. If the developer declines, carry on without it.
- After you change code, run `graphify update .` to refresh your local graph. Never commit or push `graphify-out/graph.json`.
- Never run `/graphify . --update` or `graphify merge-graphs`. Maintainers rebuild the committed graph (see [Knowledge graph](docs/internal/knowledge-graph.md)).

## Guardrails

These rules always apply, in every AI tool, skill and prompt.

- Never run a `git` or `gh` command that changes history or a remote. That includes `git add` for a commit, `commit`, `push`, `rebase`, `tag`, `branch -D`, `reset --hard`, creating or merging a pull request, commenting on an issue or pull request, and `gh secret set`. Print the exact command for the developer to run. With consent, you can run `git clone`, `git checkout`, `git status` and `git diff`.
- Never delete or overwrite anything outside this plugin's folder, including sibling repositories. You can clone a sibling that doesn't exist yet.
- Never run a package manager or an asset build without explicit consent. Print the command instead. The one exception is `npm run init`, on a clean working tree.
- Never read, log or send secret values.
- Never edit another file to wire in a feature without showing the diff and getting consent.
