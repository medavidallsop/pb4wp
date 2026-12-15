<?php

declare( strict_types = 1 );

/**
 * PHPUnit bootstrap.
 *
 * @package PluginName
 */

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/../' );
}

if ( ! defined( 'PLUGIN_NAME_PLUGIN_BASENAME' ) ) {
	define( 'PLUGIN_NAME_PLUGIN_BASENAME', 'plugin-name/plugin-name.php' );
}

if ( ! defined( 'PLUGIN_NAME_PLUGIN_DIR_PATH' ) ) {
	define( 'PLUGIN_NAME_PLUGIN_DIR_PATH', dirname( __DIR__ ) . '/' );
}

if ( ! defined( 'PLUGIN_NAME_PLUGIN_DIR_URL' ) ) {
	define( 'PLUGIN_NAME_PLUGIN_DIR_URL', 'http://example.com/wp-content/plugins/plugin-name/' );
}

if ( ! defined( 'PLUGIN_NAME_PLUGIN_VERSION' ) ) {
	define( 'PLUGIN_NAME_PLUGIN_VERSION', '1.0.0' );
}

require_once dirname( __DIR__ ) . '/vendor/autoload.php';
