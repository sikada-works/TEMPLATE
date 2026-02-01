<?php
/**
 * Uninstall script - runs when plugin is deleted
 *
 * This file is called automatically by WordPress when the plugin
 * is deleted via the WordPress admin interface.
 *
 * @package {Vendor}\{PluginName}
 * @since 1.0.0
 */

// Exit if not called by WordPress
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

global $wpdb;

// Delete options
delete_option('{plugin_prefix}_version');
delete_option('{plugin_prefix}_settings');

// Delete transients
delete_transient('{plugin_prefix}_cache');

// Delete tables
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}{plugin_prefix}_example");

// Delete user meta created by the plugin
$wpdb->query("DELETE FROM {$wpdb->usermeta} WHERE meta_key LIKE '{plugin_prefix}_%'");

// Delete post meta created by the plugin
$wpdb->query("DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE '{plugin_prefix}_%'");

// Clear any cached data
wp_cache_flush();

// Fire uninstall hook for extensions
do_action('{plugin_prefix}_uninstalled');
