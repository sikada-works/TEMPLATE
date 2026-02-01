/**
 * Example Admin JavaScript
 *
 * @package {Vendor}\{PluginName}
 * @since 1.0.0
 */

(function ($) {
    'use strict';

    /**
     * Initialize admin functionality
     */
    $(document).ready(function () {
        console.log('{PLUGIN_NAME} admin loaded');
        console.log('API Base:', window.{ pluginPrefix }Data.apiBase);

        // Example: Fetch data from REST API
        // fetch(window.{pluginPrefix}Data.apiBase + '/items', {
        // 	headers: {
        // 		'X-WP-Nonce': window.{pluginPrefix}Data.nonce
        // 	}
        // })
        // .then(response => response.json())
        // .then(data => {
        // 	console.log('Items:', data);
        // });
    });

})(jQuery);
