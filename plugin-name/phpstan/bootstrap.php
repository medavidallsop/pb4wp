<?php
/**
 * PHPStan bootstrap for plugin constants defined at runtime in plugin-name.php.
 *
 * These are analysis stubs only (WordPress is not loaded here). The string values
 * below do not need to match a real site — leave them as-is unless you rename the
 * constants. PLUGIN_*_VERSION here and in `tests/bootstrap.php` is checked by
 * `version-check` against the plugin version.
 *
 * @package PluginName
 */

declare( strict_types = 1 );

// Stub values — no need to change these for your local/site URLs or paths.
define( 'PLUGIN_NAME_PLUGIN_BASENAME', 'plugin-name/plugin-name.php' );
define( 'PLUGIN_NAME_PLUGIN_DIR_PATH', '/tmp/plugin-name/' );
define( 'PLUGIN_NAME_PLUGIN_DIR_URL', 'https://example.invalid/wp-content/plugins/plugin-name/' );

// Must match the plugin version (enforced by version-check).
define( 'PLUGIN_NAME_PLUGIN_VERSION', '1.0.0' );
