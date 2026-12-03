<?php

declare( strict_types = 1 );

namespace VendorName\PluginName;

defined( 'ABSPATH' ) or exit;

/**
 * Example class.
 *
 * @since 1.0.0
 */
class Example_Class {

	/**
	 * Constructor.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		add_action( 'wp_footer', array( $this, 'method_example' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_example' ) );
	}

	/**
	 * Method example.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function method_example(): void {
		esc_html_e( 'Example method for Plugin Name.', 'plugin-name' );
	}

	/**
	 * Enqueue example.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function enqueue_example(): void {
		$asset_file = PLUGIN_NAME_PLUGIN_DIR_PATH . 'assets/example.asset.php';
		$asset      = file_exists( $asset_file )
			? require $asset_file
			: array(
				'dependencies' => array(),
				'version'      => PLUGIN_NAME_PLUGIN_VERSION,
			);

		wp_enqueue_style(
			'plugin-name-example',
			PLUGIN_NAME_PLUGIN_DIR_URL . 'assets/example.css',
			array(),
			$asset['version']
		);

		wp_enqueue_script(
			'plugin-name-example',
			PLUGIN_NAME_PLUGIN_DIR_URL . 'assets/example.js',
			$asset['dependencies'],
			$asset['version'],
			true
		);

		wp_set_script_translations(
			'plugin-name-example',
			'plugin-name',
			PLUGIN_NAME_PLUGIN_DIR_PATH . 'i18n/languages'
		);
	}
}
