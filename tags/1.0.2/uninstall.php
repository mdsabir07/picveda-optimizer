<?php

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

/**
 * Cleanup settings and metadata on uninstall.
 */

delete_option('picvop_enable_auto_opt');
delete_option('picvop_enable_webp');
delete_option('picvop_enable_lazy_loading');
delete_option('picvop_enable_seo');
delete_option('picvop_skip_images');

$picvop_meta_keys = [
    '_picvop_optimized',
    '_picvop_optimized_path',
    '_picvop_alt_text',
    '_picvop_seo_title',
    '_picvop_bulk_done'
];

foreach ($picvop_meta_keys as $picvop_meta_key) {
    delete_post_meta_by_key($picvop_meta_key);
}
