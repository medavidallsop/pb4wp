<img src=".github/images/banner.webp" width="160" alt="Plugin Boilerplate for WordPress (PB4WP)" />

# Plugin Boilerplate for WordPress (PB4WP)

This is the boilerplate I use to build and maintain my own WordPress plugins. It is public in case it is useful for your projects too - it reflects how I like to work, not a one-size-fits-all starter for every plugin author.

Clone and rename it when starting something new, or lift the parts you want. Shared rules for plugins built from this boilerplate live in [`AGENTS.md`](./AGENTS.md).

## Requirements

A POSIX compliant operating system (e.g. macOS, Linux) is assumed. If you're working on a Windows machine, the recommended approach is to use [WSL](https://learn.microsoft.com/en-us/windows/wsl/install) (available since Windows 10).

- [Composer](https://getcomposer.org/doc/00-intro.md)
- [Node.js](https://nodejs.org/en) (LTS)
- [PHP](https://www.php.net/manual/en/install.php)
- [PNPM](https://pnpm.io/installation)
- [WP-CLI](https://wp-cli.org/#installing) (used by the i18n and zip scripts)

## Features

- PSR-4 autoloading, strict typing, and namespaced PHP
- Asset pipeline via `@wordpress/scripts` (JS/JSX/CSS/SCSS → `/assets` with `.asset.php` dependency manifests, RTL CSS, and watch mode)
- PNPM for Node dependencies; Composer for PHP
- PHP Scoper via WPify for prefixed third-party PHP deps (`vendor-prefixed`)
- PHPCS (WPCS + PHPCompatibilityWP), PHPStan (WordPress + WooCommerce stubs), Prettier, PHPUnit + Brain Monkey
- i18n: `.pot` / `.po` / `.mo` / JS `.json` generation
- Zip packaging with `.distignore`, plus readme/version helper scripts
- Optional WordPress Playground `blueprint.json` (wp.org Try / Playground)

## Installation

1. Clone the repo, and rename the `plugin-name` folder, `plugin-name.php` and `/i18n/languages/plugin-name.pot` to your plugin name.

2. Do a find and replace of these terms, e.g., if the plugin is `Example Name` by `Example Vendor` then:

> ⚠️ **IMPORTANT: All these values are case-sensitive. Do not modify `Plugin Name:` in your plugin header.**

| Original Term  | Replace With     |
|----------------|------------------|
| `Plugin Name`  | `Example Name`   |
| `PluginName`   | `ExampleName`    |
| `plugin-name`  | `example-name`   |
| `plugin_name`  | `example_name`   |
| `Plugin_Name`  | `Example_Name`   |
| `PLUGIN_NAME`  | `EXAMPLE_NAME`   |
| `Vendor Name`  | `Example Vendor` |
| `VendorName`   | `ExampleVendor`  |
| `vendor-name`  | `example-vendor` |

The `plugin-name` replacement also updates `blueprint.json` (plugin slug). After rename, set `landingPage` if your plugin has an admin screen other than the Plugins list.

3. Modify your renamed `plugin-name.php` to your requirements, e.g., plugin URI, description, etc.

4. Modify `readme.txt` to your requirements, e.g., contributors, tags, etc. Compare your readme.txt to the [WordPress.org example](https://wordpress.org/plugins/readme.txt), and [validate your readme.txt](https://wordpress.org/plugins/developers/readme-validator/).

5. Add your renamed `plugin-name` folder to your WordPress `/wp-content/plugins` folder, or symlink it from another location.

6. In your terminal from your renamed `plugin-name` folder, run these commands:

- `composer install`
- `pnpm install`

This will install the dependencies.

After the installation steps, you'll see various files; some of these are dev files that won't end up in the final built zip. Some folders/files are only generated upon certain development scripts being run.

## Assets

Source files live in `client/`. `@wordpress/scripts` (extending its default webpack config in `webpack.config.js`) compiles them into `assets/` for enqueueing, supporting modern JS, JSX/React, CSS, and SCSS.

The included example is intentionally small: `client/example.js` imports `@wordpress/i18n` and `client/example.scss`. That one entry builds `assets/example.js`, `assets/example.css`, `assets/example-rtl.css`, and `assets/example.asset.php`.

To add another front-end or admin asset, add a file under `client/`, register it in the `entries` object in `webpack.config.js`, and enqueue the matching file from `assets/` using the generated `*.asset.php` file for its `dependencies` and `version` (see `src/Example_Class.php`). You can import CSS/SCSS (or packages) from JS, or use a CSS/SCSS file as its own entry.

`assets/images/` is preserved on build for tracked static files (webpack also preserves `assets/fonts/` if you add one). Built JS/CSS/PHP files under `assets/` are gitignored.

### Blocks

Block auto-discovery is enabled out of the box (`--webpack-src-dir=client`). To add a Gutenberg block, create a subfolder under `client/blocks/` (e.g. `client/blocks/my-block/`) containing a `block.json` and its JS/SCSS/PHP files. `@wordpress/scripts` will automatically compile it into `assets/blocks/my-block/` alongside your manual entries in `webpack.config.js`.

Register the compiled block in PHP on `init`:

```php
register_block_type( PLUGIN_NAME_PLUGIN_DIR_PATH . 'assets/blocks/my-block' );
```

## PHP

### Examples

General and lifecycle-based code examples are included. Amend or remove these as needed for your plugin.

| File                            | Description                                                     |
|---------------------------------|-----------------------------------------------------------------|
| `src/Example_Class.php`         | Example of a class, includes enqueue examples.                  |
| `src/Lifecycle/Activator.php`   | Can be used for activation, e.g., setting a transient.          |
| `src/Lifecycle/Deactivator.php` | Can be used for deactivation, e.g., clearing scheduled hooks.   |
| `src/Lifecycle/Installer.php`   | Can be used for installation, e.g., creating database tables.   |
| `src/Lifecycle/Updater.php`     | Can be used for updating, e.g., add a new option.               |
| `src/Lifecycle/Uninstaller.php` | Cleanup on delete via `Uninstaller::uninstall()` (no root `uninstall.php`). |

The classes are autoloaded by Composer and get instantiated from your renamed `plugin-name.php`.

### Scoper

Add any required (non-dev) Composer dependencies to `composer-scoped.json`, and they will be automatically namespaced (e.g., `VendorName\PluginName\Scoped`) to avoid version clashes. [WPify Scoper](https://github.com/wpify/scoper) handles the scoping process behind the scenes. Prefixed packages land in `vendor-prefixed`, which [Plugin Check](https://wordpress.org/plugins/plugin-check/) 1.7.0+ ignores by default (along with `vendor_prefixed`).

### Tests (PHPUnit)

PHPUnit is configured with two suites so unit and WordPress-loaded tests stay separate as the plugin grows:

| Path | Purpose |
|------|---------|
| `tests/unit/` | Isolated unit tests with [Brain Monkey](https://brain-wp.github.io/BrainMonkey/) - no WordPress install required. Put most plugin tests here. |
| `tests/unit/Test_Case.php` | Shared base test case (Brain Monkey `setUp` / `tearDown`). Extend this in unit tests. |
| `tests/integration/` | Reserved for integration tests that need a real WordPress bootstrap/database. Empty by default; add tests here when you need end-to-end WP behavior. |
| `tests/bootstrap.php` | Shared PHPUnit bootstrap (defines plugin constants for tests; `*_PLUGIN_DIR_PATH` uses the real plugin directory). |

See `tests/unit/Example_Test.php` for a minimal harness example (it does not depend on `Example_Class`). Run `pnpm run phpunit:check` (or `composer phpunit`) to run both suites.

### Static Analysis (PHPStan)

PHPStan is separate from PHPUnit - config lives in `phpstan.neon` (level 5) with WordPress and WooCommerce stubs. Runtime plugin constants are stubbed in `phpstan/bootstrap.php` (placeholder values; rename the constant names with the rest of the plugin). The same `PLUGIN_*_VERSION` stub is also defined in `tests/bootstrap.php` for PHPUnit - `version-check` keeps both aligned with the plugin version. Run `pnpm run phpstan:check`.

## Scripts

There are several included PNPM scripts which can be run, some of which in turn run the associated Composer scripts. It is recommended to use these rather than the Composer scripts directly:

| Command              | Description                                                                                                                | Usage                     |
|----------------------|----------------------------------------------------------------------------------------------------------------------------|---------------------------|
| `build`              | Builds client assets via `@wordpress/scripts`.                                                                             | `pnpm run build`          |
| `build:i18n`         | Builds assets, then generates i18n files.                                                                                  | `pnpm run build:i18n`     |
| `phpcs:check`        | Runs PHP CodeSniffer (WPCS + PHPCompatibilityWP) to check coding standards and PHP 7.4+ compatibility; logs to phpcs-report.txt. | `pnpm run phpcs:check`    |
| `phpcs:fix`          | Runs PHP CodeSniffer (phpcbf) to automatically fix coding standard violations.                                             | `pnpm run phpcs:fix`      |
| `phpstan:check`      | Runs PHPStan static analysis (WordPress + WooCommerce stubs).                                                              | `pnpm run phpstan:check`  |
| `phpunit:check`      | Runs PHPUnit tests.                                                                                                        | `pnpm run phpunit:check`  |
| `prettier:check`     | Checks code formatting using Prettier.                                                                                     | `pnpm run prettier:check` |
| `prettier:fix`       | Fixes code formatting issues using Prettier.                                                                               | `pnpm run prettier:fix`   |
| `readme:update`      | Updates readme.txt "Tested up to" to latest WordPress version and replaces changelog date placeholder 0000-00-00 to today. | `pnpm run readme:update`  |
| `version:check`      | Checks for matching version numbers in plugin header, readme.txt, etc.                                                     | `pnpm run version:check`  |
| `version:wp:check`   | Checks the minimum WordPress version against PHP APIs (WP Since) and JavaScript requirements such as `react-jsx-runtime` (WP 6.6) and `createRoot()` (WP 6.2). | `pnpm run version:wp:check` |
| `watch`              | Watches `/client` and rebuilds `/assets` via `@wordpress/scripts`.                                                         | `pnpm run watch`          |
| `zip`                | Creates a zip file of the plugin.                                                                                          | `pnpm run zip`            |
| `zip:release`        | Runs phpcs, PHPStan, Prettier, and PHPUnit checks, then updates readme.txt, checks versions, builds, and zips. Stops if any step fails. | `pnpm run zip:release` |

Amend/remove these scripts as required.

## Zip

To generate a zip, run `pnpm run zip` or `pnpm run zip:release` script, see differences in the scripts section above; to exclude specific files/folders, add them to `.distignore`.

The zip will be created in `/zip`. Note: The `build:i18n` script is run automatically before zipping.

## WordPress Playground Blueprint

`blueprint.json` is a minimal [WordPress Playground](https://developer.wordpress.org/playground/blueprints) blueprint: log in, install the plugin from wordpress.org by slug, and activate it. It is listed in `.distignore` so it is not shipped in the release zip.

Keeping the file in the Git repo is not enough for the plugin directory Live Preview. Commit it to the WordPress.org SVN assets folder as `/assets/blueprints/blueprint.json` (the directory assets folder next to `trunk`, not the plugin `assets/` build output), then set Live Preview to public from the plugin Advanced view. See [Previews and Blueprints](https://developer.wordpress.org/plugins/wordpress-org/previews-and-blueprints/). If the plugin is not distributed on wordpress.org (or you do not need Playground), delete `blueprint.json`. After find-and-replace, the slug should already match; update `landingPage` when you add a real admin screen.

## Conventions

PB4WP is also the structural and convention baseline for my other WordPress plugins. Downstream plugins should follow this repo's layout and practices where practical (tooling, folder structure, copy style, and so on).

Shared rules live in [`AGENTS.md`](./AGENTS.md) at the repo root. The starter under `plugin-name/` includes a short local [`AGENTS.md`](./plugin-name/AGENTS.md) that points here (and stays out of release zips via `.distignore`). Downstream plugins keep the same thin file instead of copying the full policy.

Each thin `AGENTS.md` should include an **Exceptions** section. Use a short placeholder when there are none yet. List only deliberate divergences from PB4WP there (for example a licensing SDK that owns uninstall, unscoped vendor deps, or an extra root bootstrap file). Do not restate the full baseline.
