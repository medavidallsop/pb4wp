/*
Add package dependencies via package.json, then import them here.
Add new client entry points in webpack.config.js when you need another built file.
*/

// import example from 'example'; // Import from a package.
import './example.scss';
console.log('Example string.');
console.log(wp.i18n.__('Example translated string.', 'plugin-name')); // To use a translated string, ensure wp_enqueue_script is called with wp-i18n as a dependency.
