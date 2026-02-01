<?php
/**
 * Plugin Name: {PLUGIN_NAME}
 * Plugin URI: https://example.com/{plugin-slug}
 * Description: Brief description of your plugin
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: {plugin-text-domain}
 * Domain Path: /languages
 */

namespace {Vendor}\{PluginName};

// Exit if accessed directly
if (!defined('ABSPATH')) {
	exit;
}

// Plugin constants
define('{PLUGIN_PREFIX}_VERSION', '1.0.0');
define('{PLUGIN_PREFIX}_PLUGIN_FILE', __FILE__);
define('{PLUGIN_PREFIX}_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('{PLUGIN_PREFIX}_PLUGIN_URL', plugin_dir_url(__FILE__));

// Composer autoloader
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
	require_once __DIR__ . '/vendor/autoload.php';
}

/**
 * Initialize plugin
 *
 * @since 1.0.0
 */
function init_plugin() {
	if (class_exists('\\{Vendor}\\{PluginName}\\Core\\Plugin')) {
		\{Vendor}\{PluginName}\Core\Plugin::get_instance();
	}
}
add_action('plugins_loaded', __NAMESPACE__ . '\\init_plugin');

/**
 * Activation hook
 *
 * @since 1.0.0
 */
register_activation_hook(__FILE__, function() {
	if (class_exists('\\{Vendor}\\{PluginName}\\Core\\Plugin')) {
		\{Vendor}\{PluginName}\Core\Plugin::activate();
	}
});

/**
 * Deactivation hook
 *
 * @since 1.0.0
 */
register_deactivation_hook(__FILE__, function() {
	if (class_exists('\\{Vendor}\\{PluginName}\\Core\\Plugin')) {
		\{Vendor}\{PluginName}\Core\Plugin::deactivate();
	}
});
