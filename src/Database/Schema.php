<?php

namespace {Vendor}\{PluginName}\Database;

/**
 * Database Schema Management
 *
 * Handles creation and management of custom database tables.
 *
 * @since 1.0.0
 */
class Schema
{
	/**
	 * Table name constants
	 */
	const TABLE_EXAMPLE = '{plugin_prefix}_example';

	/**
	 * Create database tables
	 *
	 * CRITICAL: Follow dbDelta formatting rules exactly:
	 * - Two spaces (not tabs) after PRIMARY KEY
	 * - Two spaces after KEY
	 * - Uppercase SQL keywords
	 * - No trailing spaces
	 *
	 * @since 1.0.0
	 */
	public static function create_tables()
	{
		global $wpdb;

		$charset_collate = $wpdb->get_charset_collate();

		// Example table
		$table_name = $wpdb->prefix . self::TABLE_EXAMPLE;

		$sql = "CREATE TABLE $table_name (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  user_id bigint(20) unsigned NOT NULL,
  title varchar(255) NOT NULL,
  content longtext,
  status varchar(50) DEFAULT 'draft',
  created_at datetime DEFAULT CURRENT_TIMESTAMP,
  updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY  (id),
  KEY user_id (user_id),
  KEY status (status)
) $charset_collate;";

		require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
		dbDelta($sql);

		// Log any errors
		if ($wpdb->last_error) {
			error_log('{PLUGIN_NAME} Schema Error: ' . $wpdb->last_error);
		}
	}

	/**
	 * Get table name with prefix
	 *
	 * @since 1.0.0
	 * @param string $table Table name constant
	 * @return string Full table name with WordPress prefix
	 */
	public static function get_table_name($table)
	{
		global $wpdb;
		return $wpdb->prefix . $table;
	}
}
