<?php
/*
Plugin Name: PicVeda Optimizer
Description: Privacy-first, local-only image optimizer for WordPress and WooCommerce featuring Context-Aware SEO and Smart Skipping.
Version: 1.0.2
Author: msitheme
Author URI: https://profiles.wordpress.org/msitheme/
License: GPL v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: picveda-optimizer
Domain Path: /languages
Requires PHP: 7.4
*/

if (!defined('ABSPATH')) {
    exit;
}

define('PICVOP_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('PICVOP_PLUGIN_URL', plugin_dir_url(__FILE__));
define('PICVOP_VERSION', '1.0.2');

require_once PICVOP_PLUGIN_PATH . 'includes/class-media-hooks.php';
require_once PICVOP_PLUGIN_PATH . 'includes/class-image-optimizer.php';
require_once PICVOP_PLUGIN_PATH . 'includes/class-seo-generator.php';
require_once PICVOP_PLUGIN_PATH . 'includes/class-bulk-processor.php';

function picvop_init_plugin() {

    new PICVOP_Media_Hooks();
    new PICVOP_Bulk_Processor();

    if (is_admin()) {
        require_once PICVOP_PLUGIN_PATH . 'admin/class-admin.php';
        new PICVOP_Admin();
    }
}

add_action('plugins_loaded', 'picvop_init_plugin');
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'picvop_add_settings_link');

function picvop_add_settings_link($links) {
    $settings_link = '<a href="options-general.php?page=picvop-settings">' . esc_html__('Settings', 'picveda-optimizer') . '</a>';
    array_unshift($links, $settings_link);
    return $links;
}
