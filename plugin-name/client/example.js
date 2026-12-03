/*
Add package dependencies via package.json, then import them here.
Add new client entry points in webpack.config.js when you need another built file.
*/

// import example from 'example'; // Import from a package.
import { __ } from '@wordpress/i18n';
import './example.scss';

console.log('Example string.');
console.log(__('Example translated string.', 'plugin-name'));
