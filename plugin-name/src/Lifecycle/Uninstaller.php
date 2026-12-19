<?php

declare( strict_types = 1 );

namespace VendorName\PluginName\Lifecycle;

defined( 'ABSPATH' ) or exit;

/**
 * Uninstaller class.
 *
 * Cleans up plugin data when the plugin is deleted.
 *
 * @since 1.0.0
 */
class Uninstaller {

	/**
	 * Remove plugin data on uninstall.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public static function uninstall(): void {
		delete_option( 'plugin_name_version' );
	}
}
