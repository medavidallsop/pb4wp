<?php

$wp_since_bin = './vendor/bin/wp-since';
$readme_file  = 'readme.txt';

// ============================================================================
// PHP COMPATIBILITY
// ============================================================================

// WP Since checks PHP functions, classes, methods, and hooks against Requires at least.
if ( ! file_exists( $wp_since_bin ) ) {
	fwrite( STDERR, "❌ Could not find WP Since at $wp_since_bin\n" );
	exit( 1 );
}

passthru( escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( $wp_since_bin ) . ' check', $wp_since_exit_code );
if ( 0 !== (int) $wp_since_exit_code ) {
	exit( (int) $wp_since_exit_code );
}

// ============================================================================
// DECLARED WP VERSION
// ============================================================================

$plugin_file = null;
$php_files   = glob( '*.php' );
if ( is_array( $php_files ) ) {
	foreach ( $php_files as $php_file ) {
		$contents = file_get_contents( $php_file );
		if ( false !== $contents && preg_match( '/^\s*\*\s*Plugin Name:/mi', $contents ) ) {
			$plugin_file = $php_file;
			break;
		}
	}
}

if ( null === $plugin_file ) {
	fwrite( STDERR, "❌ Could not find a plugin main file with a Plugin Name header\n" );
	exit( 1 );
}

$plugin_content = file_get_contents( $plugin_file );
$readme_content = file_get_contents( $readme_file );

if ( false === $plugin_content ) {
	fwrite( STDERR, "❌ Could not read $plugin_file\n" );
	exit( 1 );
}

if ( ! preg_match( '/^\s*\*\s*Requires at least:\s*([0-9.]+)/mi', $plugin_content, $matches ) ) {
	fwrite( STDERR, "❌ Could not find 'Requires at least:' header in $plugin_file\n" );
	exit( 1 );
}
$plugin_requires_wp = $matches[1];

if ( false === $readme_content ) {
	fwrite( STDERR, "❌ Could not read $readme_file\n" );
	exit( 1 );
}

if ( ! preg_match( '/Requires at least:\s*([0-9.]+)/i', $readme_content, $matches ) ) {
	fwrite( STDERR, "❌ Could not find 'Requires at least:' in $readme_file\n" );
	exit( 1 );
}
$readme_requires_wp = $matches[1];

if ( $plugin_requires_wp !== $readme_requires_wp ) {
	fwrite( STDERR, "❌ Requires at least mismatch: plugin header ($plugin_requires_wp) != readme.txt ($readme_requires_wp)\n" );
	exit( 1 );
}

$declared_wp = $plugin_requires_wp;

// ============================================================================
// JAVASCRIPT REQUIREMENTS
// ============================================================================

// WP Since only scans PHP, so React/admin scripts need a separate check.
// WordPress core script handles and the first version that registers them.
// Add a handle here when shipping code that depends on a newer core script.
$script_handle_min_wp = array(
	// Added in WordPress 6.6 for the automatic JSX runtime used by
	// @wordpress/scripts 28 and later. See assets/*.asset.php after a build.
	'react-jsx-runtime' => '6.6',
);

// JavaScript APIs that exist on older wp-* handles, but only from a later
// WordPress version. The handle being present is not enough.
$js_api_min_wp = array(
	'createRoot'  => array(
		'version' => '6.2',
		'reason'  => 'wp.element.createRoot() was added in WordPress 6.2',
	),
	'hydrateRoot' => array(
		'version' => '6.2',
		'reason'  => 'wp.element.hydrateRoot() was added in WordPress 6.2',
	),
);

$findings = array();

// Source files catch React usage before pnpm run build. zip:release currently
// runs version:wp:check before build:i18n, so source scanning is required.
$source_files = version_wp_check_collect_files( 'client', array( 'js', 'jsx', 'ts', 'tsx' ) );

foreach ( $source_files as $source_file ) {
	$contents = file_get_contents( $source_file );
	if ( false === $contents ) {
		continue;
	}

	if ( version_wp_check_file_uses_jsx( $source_file, $contents ) ) {
		$findings[] = array(
			'required' => $script_handle_min_wp['react-jsx-runtime'],
			'source'   => $source_file,
			'detail'   => 'JSX source will be built with the react-jsx-runtime handle (@wordpress/scripts 28+)',
		);
	}

	foreach ( $js_api_min_wp as $api => $rule ) {
		if ( version_wp_check_file_uses_api( $contents, $api ) ) {
			$findings[] = array(
				'required' => $rule['version'],
				'source'   => $source_file,
				'detail'   => $rule['reason'],
			);
		}
	}
}

// Built asset manifests are what WordPress reads when enqueueing the script.
$asset_files = version_wp_check_collect_files( 'assets', array( 'php' ) );
foreach ( $asset_files as $asset_file ) {
	if ( '.asset.php' !== substr( $asset_file, -10 ) ) {
		continue;
	}

	$asset = include $asset_file;
	if ( ! is_array( $asset ) || empty( $asset['dependencies'] ) || ! is_array( $asset['dependencies'] ) ) {
		continue;
	}

	foreach ( $asset['dependencies'] as $handle ) {
		if ( ! is_string( $handle ) || ! isset( $script_handle_min_wp[ $handle ] ) ) {
			continue;
		}

		$findings[] = array(
			'required' => $script_handle_min_wp[ $handle ],
			'source'   => $asset_file,
			'detail'   => "Built script depends on the '$handle' handle",
		);
	}
}

// Built bundles catch compiled output even if the source scan missed a pattern.
$built_js_files = version_wp_check_collect_files( 'assets', array( 'js' ) );
foreach ( $built_js_files as $built_js_file ) {
	$contents = file_get_contents( $built_js_file );
	if ( false === $contents ) {
		continue;
	}

	if ( false !== strpos( $contents, 'ReactJSXRuntime' ) ) {
		$findings[] = array(
			'required' => $script_handle_min_wp['react-jsx-runtime'],
			'source'   => $built_js_file,
			'detail'   => 'Built script references ReactJSXRuntime, which WordPress provides from 6.6',
		);
	}

	foreach ( $js_api_min_wp as $api => $rule ) {
		if ( version_wp_check_file_uses_api( $contents, $api ) ) {
			$findings[] = array(
				'required' => $rule['version'],
				'source'   => $built_js_file,
				'detail'   => $rule['reason'],
			);
		}
	}
}

// ============================================================================
// COMPARISONS
// ============================================================================

$failures         = array();
$required_wp      = $declared_wp;
$seen_failure_key = array();

foreach ( $findings as $finding ) {
	if ( version_compare( $finding['required'], $required_wp, '>' ) ) {
		$required_wp = $finding['required'];
	}

	if ( version_compare( $declared_wp, $finding['required'], '>=' ) ) {
		continue;
	}

	$failure_key = $finding['required'] . '|' . $finding['source'] . '|' . $finding['detail'];
	if ( isset( $seen_failure_key[ $failure_key ] ) ) {
		continue;
	}
	$seen_failure_key[ $failure_key ] = true;
	$failures[]                       = $finding;
}

// ============================================================================
// OUTPUT
// ============================================================================

echo "🔎 Checking JavaScript WordPress requirements...\n";
echo "✅ Minimum version declared: $declared_wp\n";

if ( empty( $failures ) ) {
	if ( version_compare( $required_wp, $declared_wp, '>' ) ) {
		// Findings existed, but all were already covered by the declared minimum.
		echo "✅ JavaScript requirements are compatible with WP $declared_wp.\n";
	} else {
		echo "✅ No extra JavaScript WordPress requirements found.\n";
	}
	exit( 0 );
}

fwrite( STDERR, "\n🚨 JavaScript compatibility issues found:\n\n" );
foreach ( $failures as $failure ) {
	fwrite( STDERR, "- {$failure['source']}: {$failure['detail']} (requires WP {$failure['required']})\n" );
}
fwrite( STDERR, "\n📌 Suggested Requires at least: $required_wp\n" );
fwrite( STDERR, "WP Since does not catch this, because it only scans PHP.\n" );
exit( 1 );

/**
 * Collect files with the given extensions under a directory.
 *
 * @param string   $directory  Directory to scan.
 * @param string[] $extensions File extensions without dots.
 * @return string[]
 */
function version_wp_check_collect_files( $directory, array $extensions ) {
	if ( ! is_dir( $directory ) ) {
		return array();
	}

	$files    = array();
	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $directory, FilesystemIterator::SKIP_DOTS )
	);

	foreach ( $iterator as $file_info ) {
		if ( ! $file_info->isFile() ) {
			continue;
		}

		$extension = strtolower( pathinfo( $file_info->getFilename(), PATHINFO_EXTENSION ) );
		if ( in_array( $extension, $extensions, true ) ) {
			$files[] = $file_info->getPathname();
		}
	}

	sort( $files );

	return $files;
}

/**
 * Detect JSX that @wordpress/scripts will compile with react-jsx-runtime.
 *
 * .jsx / .tsx files always count. For .js / .ts, look for React component
 * tags or fragments, which is how this boilerplate's admin apps are written.
 *
 * @param string $file_path File path.
 * @param string $contents  File contents.
 * @return bool
 */
function version_wp_check_file_uses_jsx( $file_path, $contents ) {
	$extension = strtolower( pathinfo( $file_path, PATHINFO_EXTENSION ) );
	if ( 'jsx' === $extension || 'tsx' === $extension ) {
		return true;
	}

	// Fragment syntax: <>...</>.
	if ( preg_match( '/<>|<\/>/', $contents ) ) {
		return true;
	}

	// Component tags such as <App /> or <Panel>. HTML tags in template strings
	// are ignored unless they use a capitalised React component name.
	return (bool) preg_match( '#<[A-Z][A-Za-z0-9]*[\s/>]#', $contents );
}

/**
 * Detect a WordPress element API in source or built JavaScript.
 *
 * Matches createRoot(, .createRoot(, and wp.element.createRoot.
 *
 * @param string $contents File contents.
 * @param string $api      API name, for example createRoot.
 * @return bool
 */
function version_wp_check_file_uses_api( $contents, $api ) {
	$quoted_api = preg_quote( $api, '/' );

	return (bool) preg_match( '/\b' . $quoted_api . '\b/', $contents );
}
