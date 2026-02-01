<?php

namespace {Vendor}\{PluginName}\Admin;

/**
 * Admin Page
 *
 * Registers and renders the main admin page for the plugin.
 *
 * @since 1.0.0
 */
class AdminPage
{
	/**
	 * Page hook suffix
	 *
	 * @var string
	 */
	private $page_hook;

	/**
	 * Initialize
	 *
	 * @since 1.0.0
	 */
	public function init()
	{
		add_action('admin_menu', [$this, 'add_menu_page']);
		add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);
	}

	/**
	 * Add admin menu page
	 *
	 * @since 1.0.0
	 */
	public function add_menu_page()
	{
		$this->page_hook = add_menu_page(
			__('{PLUGIN_NAME}', '{plugin-text-domain}'),
			__('{PLUGIN_NAME}', '{plugin-text-domain}'),
			'manage_options',
			'{plugin-slug}',
			[$this, 'render_page'],
			'dashicons-admin-generic',
			30
		);
	}

	/**
	 * Enqueue admin assets
	 *
	 * @since 1.0.0
	 * @param string $hook Current admin page hook
	 */
	public function enqueue_assets($hook)
	{
		// Only load on our admin page
		if ($hook !== $this->page_hook) {
			return;
		}

		// Enqueue styles
		wp_enqueue_style(
			'{plugin-slug}-admin',
			{PLUGIN_PREFIX}_PLUGIN_URL . 'admin/css/admin.css',
			[],
			{PLUGIN_PREFIX}_VERSION,
			'all'
		);

		// Enqueue scripts
		wp_enqueue_script(
			'{plugin-slug}-admin',
			{PLUGIN_PREFIX}_PLUGIN_URL . 'admin/js/admin.js',
			['jquery', 'wp-api'],
			{PLUGIN_PREFIX}_VERSION,
			true
		);

		// Localize script data
		wp_localize_script('{plugin-slug}-admin', '{pluginPrefix}Data', [
			'apiBase' => rest_url('{plugin-slug}/v1'),
			'nonce' => wp_create_nonce('wp_rest'),
			'ajaxUrl' => admin_url('admin-ajax.php'),
			'pluginUrl' => {PLUGIN_PREFIX}_PLUGIN_URL,
		]);
	}

	/**
	 * Render admin page
	 *
	 * @since 1.0.0
	 */
	public function render_page()
	{
		// Check permissions
		if (!current_user_can('manage_options')) {
			wp_die(__('You do not have sufficient permissions to access this page.', '{plugin-text-domain}'));
		}

		// Fire before render action
		do_action('{plugin_prefix}_before_admin_page_render');

		?>
		<div class="wrap {plugin-slug}-admin">
			<h1><?php echo esc_html(get_admin_page_title()); ?></h1>

			<div class="notice notice-info">
				<p>
					<?php _e('This is an example admin page. Customize this template to build your plugin admin interface.', '{plugin-text-domain}'); ?>
				</p>
			</div>

			<div class="{plugin-slug}-content">
				<h2><?php _e('Getting Started', '{plugin-text-domain}'); ?></h2>
				<p>
					<?php _e('This template includes:', '{plugin-text-domain}'); ?>
				</p>
				<ul>
					<li><?php _e('✓ PSR-4 autoloading structure', '{plugin-text-domain}'); ?></li>
					<li><?php _e('✓ REST API example controller', '{plugin-text-domain}'); ?></li>
					<li><?php _e('✓ Database schema management', '{plugin-text-domain}'); ?></li>
					<li><?php _e('✓ Admin page with asset enqueuing', '{plugin-text-domain}'); ?></li>
					<li><?php _e('✓ Extensibility hooks and filters', '{plugin-text-domain}'); ?></li>
					<li><?php _e('✓ Security best practices', '{plugin-text-domain}'); ?></li>
				</ul>

				<h3><?php _e('Next Steps', '{plugin-text-domain}'); ?></h3>
				<ol>
					<li><?php _e('Replace all placeholders with your plugin details', '{plugin-text-domain}'); ?></li>
					<li><?php _e('Customize the database schema in Schema.php', '{plugin-text-domain}'); ?></li>
					<li><?php _e('Add your REST API endpoints', '{plugin-text-domain}'); ?></li>
					<li><?php _e('Build your admin interface', '{plugin-text-domain}'); ?></li>
					<li><?php _e('Add Gutenberg blocks if needed', '{plugin-text-domain}'); ?></li>
				</ol>
			</div>
		</div>
		<?php

		// Fire after render action
		do_action('{plugin_prefix}_after_admin_page_render');
	}
}
