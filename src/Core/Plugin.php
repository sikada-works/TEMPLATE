<?php

namespace {Vendor}\{PluginName}\Core;

/**
 * Main Plugin Class
 *
 * Handles plugin initialization and service registration.
 *
 * @since 1.0.0
 */
class Plugin
{
	/**
	 * Plugin instance
	 *
	 * @var Plugin
	 */
	private static $instance;

	/**
	 * Get plugin instance
	 *
	 * @since 1.0.0
	 * @return Plugin
	 */
	public static function get_instance()
	{
		if (!isset(self::$instance)) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor
	 *
	 * @since 1.0.0
	 */
	private function __construct()
	{
		$this->init();
	}

	/**
	 * Initialize plugin
	 *
	 * @since 1.0.0
	 */
	private function init()
	{
		// Load text domain
		add_action('init', [$this, 'load_textdomain']);

		// Register services
		$this->register_services();

		// Fire loaded hook
		do_action('{plugin_prefix}_loaded');
	}

	/**
	 * Load plugin text domain
	 *
	 * @since 1.0.0
	 */
	public function load_textdomain()
	{
		load_plugin_textdomain(
			'{plugin-text-domain}',
			false,
			dirname(plugin_basename({PLUGIN_PREFIX}_PLUGIN_FILE)) . '/languages'
		);
	}

	/**
	 * Register plugin services
	 *
	 * @since 1.0.0
	 */
	private function register_services()
	{
		// Register admin page
		if (class_exists('{Vendor}\\{PluginName}\\Admin\\AdminPage')) {
			(new \{Vendor}\{PluginName}\Admin\AdminPage())->init();
		}

		// Register REST API controllers
		if (class_exists('{Vendor}\\{PluginName}\\API\\ExampleController')) {
			add_action('rest_api_init', function() {
				(new \{Vendor}\{PluginName}\API\ExampleController())->register_routes();
			});
		}

		// Register blocks (if needed)
		// add_action('init', [$this, 'register_blocks']);
	}

	/**
	 * Register Gutenberg blocks
	 *
	 * Uncomment and customize as needed
	 *
	 * @since 1.0.0
	 */
	// public function register_blocks()
	// {
	// 	register_block_type({PLUGIN_PREFIX}_PLUGIN_DIR . 'blocks/example-block');
	// }

	/**
	 * Plugin activation
	 *
	 * @since 1.0.0
	 */
	public static function activate()
	{
		// Create database tables
		if (class_exists('{Vendor}\\{PluginName}\\Database\\Schema')) {
			\{Vendor}\{PluginName}\Database\Schema::create_tables();
		}

		// Set default options
		add_option('{plugin_prefix}_version', {PLUGIN_PREFIX}_VERSION);

		// Schedule cron events (example)
		// if (!wp_next_scheduled('{plugin_prefix}_daily_task')) {
		// 	wp_schedule_event(time(), 'daily', '{plugin_prefix}_daily_task');
		// }

		// Flush rewrite rules if CPTs/taxonomies are registered
		flush_rewrite_rules();

		// Fire activation hook for extensions
		do_action('{plugin_prefix}_activated');
	}

	/**
	 * Plugin deactivation
	 *
	 * @since 1.0.0
	 */
	public static function deactivate()
	{
		// Clear scheduled cron events (example)
		// $timestamp = wp_next_scheduled('{plugin_prefix}_daily_task');
		// if ($timestamp) {
		// 	wp_unschedule_event($timestamp, '{plugin_prefix}_daily_task');
		// }

		// Flush rewrite rules
		flush_rewrite_rules();

		// Fire deactivation hook for extensions
		do_action('{plugin_prefix}_deactivated');
	}
}
