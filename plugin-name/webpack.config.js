const path = require('path');
const MiniCssExtractPlugin = require('mini-css-extract-plugin');
const CssMinimizerPlugin = require('css-minimizer-webpack-plugin');
const RemoveEmptyScriptsPlugin = require('webpack-remove-empty-scripts');

const assetsPath = path.resolve(__dirname, 'assets');

// Entry points under /client. Add one entry per built asset pair (name.js + name.css).
// Styles are usually imported from JS; a CSS/SCSS path also works as an entry (empty JS is removed).
const entries = {
	example: './client/example.js',
};

// Base configuration shared between minified and non-minified.
const baseConfig = {
	entry: entries,
	stats: 'minimal',
	cache: {
		type: 'filesystem',
	},
	module: {
		rules: [
			{
				test: /\.css$/,
				use: [MiniCssExtractPlugin.loader, 'css-loader'],
			},
			{
				test: /\.scss$/,
				use: [MiniCssExtractPlugin.loader, 'css-loader', 'sass-loader'],
			},
		],
	},
};

/*
Minified configuration.

Enqueue the .min.js / .min.css files in production.
*/
const minifiedConfig = {
	...baseConfig,
	name: 'minified',
	output: {
		filename: '[name].min.js',
		path: assetsPath,
		// Keep tracked non-built assets (e.g. images/) when cleaning.
		clean: {
			keep: (asset) => asset === 'images' || asset.startsWith('images/'),
		},
	},
	plugins: [
		new RemoveEmptyScriptsPlugin(),
		new MiniCssExtractPlugin({
			filename: '[name].min.css',
		}),
	],
	optimization: {
		minimizer: ['...', new CssMinimizerPlugin()],
		runtimeChunk: false,
		splitChunks: false,
	},
	mode: 'production',
};

/*
Non-minified configuration.

Needed for JavaScript translations:
- `wp i18n make-pot` ignores .min.js, so strings must exist in a sibling .js file.
- WordPress matches translation JSON to the non-min source alongside the enqueued .min.js.
- Source under /client is excluded from make-pot; built /assets files are scanned instead.
*/
const nonMinifiedConfig = {
	...baseConfig,
	name: 'nonMinified',
	// Run after minified so its clean step cannot wipe non-min output.
	dependencies: ['minified'],
	output: {
		filename: '[name].js',
		path: assetsPath,
		clean: false,
	},
	plugins: [
		new RemoveEmptyScriptsPlugin(),
		new MiniCssExtractPlugin({
			filename: '[name].css',
		}),
	],
	optimization: {
		minimize: false,
		runtimeChunk: false,
		splitChunks: false,
	},
	mode: 'production',
};

module.exports = [minifiedConfig, nonMinifiedConfig];
