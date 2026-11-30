<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * PICVOP_Admin
 */
class PICVOP_Admin {

    public function __construct() {

        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_init', [$this, 'register_settings']);
        add_action('admin_enqueue_scripts', [$this, 'load_assets']);
    }

    public function add_admin_menu() {

        add_options_page(
            __('PicVeda Optimizer', 'picveda-optimizer'),
            __('PicVeda Optimizer', 'picveda-optimizer'),
            'manage_options',
            'picvop-settings',
            [$this, 'render_settings_page']
        );
    }

    public function register_settings() {

        register_setting('picvop_settings_group', 'picvop_enable_auto_opt', [
            'sanitize_callback' => [$this, 'sanitize_checkbox']
        ]);

        register_setting('picvop_settings_group', 'picvop_enable_webp', [
            'sanitize_callback' => [$this, 'sanitize_checkbox']
        ]);

        register_setting('picvop_settings_group', 'picvop_enable_lazy_loading', [
            'sanitize_callback' => [$this, 'sanitize_checkbox']
        ]);

        register_setting('picvop_settings_group', 'picvop_enable_seo', [
            'sanitize_callback' => [$this, 'sanitize_checkbox']
        ]);

        register_setting('picvop_settings_group', 'picvop_skip_images', [
            'sanitize_callback' => [$this, 'sanitize_skip_images']
        ]);
    }

    public function sanitize_checkbox($value) {
        return ($value == 1) ? 1 : 0;
    }

    public function sanitize_skip_images($value) {

        if (empty($value)) {
            return '';
        }

        $lines = explode("\n", $value);
        $clean = [];

        foreach ($lines as $line) {
            $line = trim($line);

            if (!empty($line)) {
                $clean[] = sanitize_file_name($line);
            }
        }

        return implode("\n", $clean);
    }

    public function load_assets($hook) {

        if ('settings_page_picvop-settings' !== $hook) {
            return;
        }

        wp_enqueue_style(
            'picvop-admin-css',
            PICVOP_PLUGIN_URL . 'public/css/admin.css',
            [],
            PICVOP_VERSION
        );

        wp_enqueue_script(
            'picvop-admin-js',
            PICVOP_PLUGIN_URL . 'public/js/admin.js',
            ['jquery'],
            PICVOP_VERSION,
            true
        );

        wp_localize_script(
            'picvop-admin-js',
            'picvop_ajax',
            [
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce'    => wp_create_nonce('picvop_nonce'),
                'messages' => [
                    'starting' => esc_html__('Starting optimization...', 'picveda-optimizer'),
                    'ajax_failed' => esc_html__('AJAX request failed', 'picveda-optimizer'),
                    'error_prefix' => esc_html__('Error:', 'picveda-optimizer'),
                ],
            ]
        );
    }

    public function render_settings_page() {
        $template = PICVOP_PLUGIN_PATH . 'admin/settings-page.php';
        if (file_exists($template)) {
            include $template;
        }
    }
}
