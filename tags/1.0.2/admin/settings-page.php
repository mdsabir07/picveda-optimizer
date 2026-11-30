<?php

if (!defined('ABSPATH')) {
    exit;
}

?>

<div class="wrap">

    <h1><?php esc_html_e('PicVeda Optimizer', 'picveda-optimizer'); ?></h1>

    <div class="notice notice-info inline" style="margin: 20px 0; border-left-color: #2271b1;">
        <p><strong><?php esc_html_e('The PicVeda Distinction:', 'picveda-optimizer'); ?></strong> 
        <?php esc_html_e('Designed for WordPress and WooCommerce, PicVeda uses ', 'picveda-optimizer'); ?>
        <strong><?php esc_html_e('Context-Aware SEO', 'picveda-optimizer'); ?></strong> 
        <?php esc_html_e(' to map image metadata to post relevance and ', 'picveda-optimizer'); ?>
        <strong><?php esc_html_e('Smart Skipping', 'picveda-optimizer'); ?></strong> 
        <?php esc_html_e(' to protect your branding icons from quality loss.', 'picveda-optimizer'); ?></p>
    </div>

    <form method="post" action="options.php">

        <?php settings_fields('picvop_settings_group'); ?>

        <table class="form-table">

            <tr>
                <th><?php esc_html_e('Auto Image Optimization', 'picveda-optimizer'); ?></th>
                <td>
                    <label>
                    <input type="checkbox" name="picvop_enable_auto_opt" value="1"
                        <?php checked(1, get_option('picvop_enable_auto_opt'), true); ?> />
                    </label>
                    <p class="description">
                        <?php esc_html_e('Automatically optimize images when uploaded.', 'picveda-optimizer'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th><?php esc_html_e('WebP Conversion', 'picveda-optimizer'); ?></th>
                <td>
                    <label>
                    <input type="checkbox" name="picvop_enable_webp" value="1"
                        <?php checked(1, get_option('picvop_enable_webp'), true); ?> />
                    </label>
                    <p class="description">
                        <?php esc_html_e('Convert images to WebP for faster loading.', 'picveda-optimizer'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th><?php esc_html_e('Lazy Loading', 'picveda-optimizer'); ?></th>
                <td>
                    <label>
                    <input type="checkbox" name="picvop_enable_lazy_loading" value="1"
                        <?php checked(1, get_option('picvop_enable_lazy_loading'), true); ?> />
                    </label>
                    <p class="description">
                        <?php esc_html_e('Use native browser lazy loading for images after the first image in post content and widgets. The first image remains unchanged to avoid delaying a likely above-the-fold image; WordPress continues to apply its own defaults to generated images.', 'picveda-optimizer'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th><?php esc_html_e('Skip Images (WebP Conversion)', 'picveda-optimizer'); ?></th>
                <td>
                    <textarea name="picvop_skip_images" rows="5" cols="50" placeholder="logo.png
icon.png
banner.jpg"><?php echo esc_textarea(get_option('picvop_skip_images')); ?></textarea>

                    <p class="description">
                        <?php esc_html_e('Enter image file names (one per line). These images will be skipped during WebP conversion.', 'picveda-optimizer'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th><?php esc_html_e('SEO Automation', 'picveda-optimizer'); ?></th>
                <td>
                    <label>
                    <input type="checkbox" name="picvop_enable_seo" value="1"
                        <?php checked(1, get_option('picvop_enable_seo'), true); ?> />
                    </label>
                    <p class="description">
                        <?php esc_html_e('Auto-generate Context-Aware ALT text using Post Titles for better ranking.', 'picveda-optimizer'); ?>
                    </p>
                </td>
            </tr>

        </table>

        <?php submit_button(esc_html__('Save Settings', 'picveda-optimizer')); ?>

    </form>

    <hr />

    <h2><?php esc_html_e('Bulk Optimization', 'picveda-optimizer'); ?></h2>

    <p><?php esc_html_e('Optimize all existing images in your media library.', 'picveda-optimizer'); ?></p>

    <button id="picvop-start-bulk" class="button button-primary">
        <?php esc_html_e('Start Bulk Optimization', 'picveda-optimizer'); ?>
    </button>

    <div id="picvop-progress"></div>

    <p class="description" style="margin-top:15px;">
        <strong><?php esc_html_e('Note:', 'picveda-optimizer'); ?></strong> <?php esc_html_e('If you do not see the optimized images immediately on your website, please clear your website cache or perform a hard refresh (Ctrl + Shift + R) in your browser.', 'picveda-optimizer'); ?>
    </p>

</div>
