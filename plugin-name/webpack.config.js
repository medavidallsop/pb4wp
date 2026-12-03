const path = require('path');
const defaultConfig = require('@wordpress/scripts/config/webpack.config');

// Manual entry points under /client for non-block assets (e.g. admin/public JS or SCSS).
// Styles are usually imported from JS; a CSS/SCSS path also works as its own entry.
const entries = {
	example: './client/example.js',
};

module.exports = {
	...defaultConfig,
	entry: () => ({
		// Auto-discover any blocks (via block.json) under /client (configured by --webpack-src-dir=client).
		// Returns an empty object when no blocks exist, so it is safe to keep enabled for non-block plugins.
		...defaultConfig.entry(),
		// Merge manual entries after auto-discovered blocks so explicit entries take precedence if names overlap.
		...entries,
	}),
	output: {
		...defaultConfig.output,
		// Emit built assets into /assets instead of @wordpress/scripts' default /build directory.
		// Default clean rules still preserve /assets/images and /assets/fonts.
		path: path.resolve(__dirname, 'assets'),
	},
};
