# Conventions

This file is the shared baseline for plugins built from Plugin Boilerplate for WordPress (PB4WP). It lives as `AGENTS.md` so coding agents pick it up automatically.

Downstream plugins should follow these conventions where practical. Prefer matching PB4WP structure and tooling over inventing a parallel layout. Document a deliberate exception in that plugin only when it must diverge.

## Role of this repo

- PB4WP is the structural and convention source of truth.
- Downstream plugins inherit that baseline; they are not expected to stay byte-identical, but they should stay recognizably aligned.
- Humans and coding agents should treat this file as policy, not optional flavor.

## Project structure

Prefer the boilerplate layout unless there is a clear reason not to:

- Main plugin bootstrap file at the plugin root
- `src/` for PHP classes (PSR-4, strict types, namespaced)
- `client/` for JS/JSX/CSS/SCSS sources; built output in `assets/`
- `tests/` + `phpstan/` for PHPUnit and PHPStan bootstrapping
- `bin/` for version, readme, zip, and related helpers
- `i18n/languages/` for translation files
- `blueprint.json` for WordPress Playground (optional; see README)
- Root quality configs: `phpcs.xml`, `phpstan.neon`, `phpunit.xml.dist`, `package.json`, `composer.json`

Keep lifecycle code under `src/Lifecycle/` when using the boilerplate pattern (`Activator`, `Deactivator`, `Installer`, `Updater`, `Uninstaller`). Uninstall cleanup belongs in `Uninstaller::uninstall()` - do not use a root `uninstall.php`. Wire it with `register_uninstall_hook`, or with your licensing SDK's uninstall callback when that SDK forbids `uninstall.php`. Keep third-party PHP deps scoped under `vendor-prefixed/` when the plugin uses PHP Scoper.

## Tooling and quality gates

When changing a downstream plugin, stay compatible with the PB4WP script/tooling shape where it already exists:

- PNPM + `@wordpress/scripts` for assets
- Composer for PHP
- PHPCS (WPCS), PHPStan, Prettier, PHPUnit + Brain Monkey
- i18n generation via the existing Composer/PNPM scripts
- `version:wp:check` for PHP APIs (WP Since) and JavaScript/React requirements that WP Since cannot see
- Zip packaging via `.distignore` and the zip scripts

Do not introduce a second competing build or test stack without a strong reason.

Exclude `AGENTS.md` from release zips via `.distignore` (development-only; not a runtime plugin file).

## Copy, spelling, and punctuation

Use US English spelling and wording (WordPress's source locale is `en_US`): for example `color`, `behavior`, `customize`, `organization`, `license` (noun and verb), `canceled`. Apply this to user-facing copy, translator strings, code comments, identifiers, and documentation.

User-facing copy should use plain ASCII hyphens (`-`), not typographic dashes:

- Do not use em dashes (`—`)
- Do not use en dashes (`–`)

Apply this to:

- Plugin headers (`Description:` and related fields)
- `readme.txt` / marketing README copy
- Admin UI strings and translator strings
- Notices, emails, and other customer-visible text

Prefer:

- `email or PDF - with live preview`
- `Settings > Plugin Name` for admin menu paths (parent > child); do not use `→` or `-` for menu hierarchy
- `Mon-Sun`, `1-28`, `from - to` for ranges

Empty placeholders in tables may use `-` instead of `—`.

Code comments may use ASCII hyphens for the same consistency. Do not "prettify" copy with Word-style punctuation.

## Changelog

In `readme.txt`, group changelog items by type, in this order: `Add`, `Update`, `Fix`. Use `Remove` after those when a release removes something. Keep items of the same type together rather than listing them in the order the work was done.

## Documentation in downstream plugins

Downstream plugins should include a short `AGENTS.md` that:

1. States the plugin is built on / aligned with PB4WP
2. Points maintainers to this file (or the PB4WP repo) as the baseline
3. Avoids duplicating the full rule set
4. Includes an **Exceptions** section (use a short placeholder when there are none yet)
5. Is listed in that plugin's `.distignore` so it is not shipped in the zip

Document only deliberate divergences in Exceptions (for example licensing SDK uninstall wiring, unscoped vendor deps, or extra root bootstrap files). Keep fuller process notes in the PB4WP README, issues, or PR descriptions. Do not fork a second long style guide inside each plugin unless the divergence is large and intentional.

## Making changes

- Prefer small, focused changes that preserve the shared layout.
- When bringing a downstream plugin closer to PB4WP, change structure toward the boilerplate rather than inventing a new pattern.
- When PB4WP itself changes a convention, update this file and then align downstream plugins when convenient.
