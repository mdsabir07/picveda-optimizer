<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * PICVOP_Bulk_Processor
 */
class PICVOP_Bulk_Processor
{

    private $optimizer;
    private $seo;

    public function __construct()
    {
        $this->optimizer = new PICVOP_Image_Optimizer();
        $this->seo = new PICVOP_SEO_Generator();

        add_action('wp_ajax_picvop_bulk_optimize', [$this, 'process_batch']);
    }

    public function process_batch()
    {
        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';

        if (!$nonce || !wp_verify_nonce($nonce, 'picvop_nonce')) {
            wp_send_json_error(__('Invalid nonce', 'picveda-optimizer'));
        }

        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Unauthorized access', 'picveda-optimizer'));
        }

        $batch_size = 10;

        global $wp_filesystem;

        if (empty($wp_filesystem)) {
            require_once ABSPATH . 'wp-admin/includes/file.php';
            WP_Filesystem();
        }

        $attachments = $this->get_unoptimized_images($batch_size);

        if (empty($attachments)) {
            wp_send_json_success([
                'done' => true,
                'message' => __('All images optimized successfully', 'picveda-optimizer')
            ]);
        }

        $failed = [];

        foreach ($attachments as $attachment_id) {
            $file_path = get_attached_file($attachment_id);
            $success = false;

            if (!$file_path) {
                $failed[] = [
                    'id' => $attachment_id,
                    'reason' => 'no_attached_file'
                ];
            } elseif (!$wp_filesystem->exists($file_path)) {
                $failed[] = [
                    'id' => $attachment_id,
                    'reason' => 'file_missing',
                    'path' => $file_path
                ];
            } else {
                $diag = $this->diagnose_image($file_path);
                if (!$diag['ok']) {
                    $failed[] = array_merge(['id' => $attachment_id], $diag);
                } else {
                    $res = $this->optimizer->optimize_image($file_path);

                    if ($res === false) {
                        $failed[] = [
                            'id' => $attachment_id,
                            'reason' => 'optimize_failed',
                            'path' => $file_path
                        ];
                    } else {
                        $success = true;

                        if ($res !== $file_path && preg_match('/\.webp$/i', $res)) {
                            update_post_meta($attachment_id, '_picvop_webp_generated', 1);
                        }

                        update_post_meta($attachment_id, '_picvop_optimized', 1);

                        $metadata = wp_get_attachment_metadata($attachment_id);
                        if (!empty($metadata['sizes'])) {
                            $base_dir = dirname($file_path);
                            foreach ($metadata['sizes'] as $size) {
                                if (empty($size['file'])) {
                                    continue;
                                }
                                $size_path = $base_dir . DIRECTORY_SEPARATOR . $size['file'];
                                $this->optimizer->optimize_image($size_path);
                            }
                        }

                        $this->seo->generate($attachment_id, $file_path);
                    }
                }
            }

            update_post_meta($attachment_id, '_picvop_bulk_done', 1);
        }

        wp_send_json_success([
            'done' => false,
            'processed' => count($attachments),
            'failed' => $failed,
            'message' => __('Batch processed successfully', 'picveda-optimizer')
        ]);
    }

    private function diagnose_image($file_path)
    {
        global $wp_filesystem;

        $info = [];

        if (!$wp_filesystem->exists($file_path)) {
            return ['ok' => false, 'reason' => 'missing'];
        }

        if (!$wp_filesystem->is_writable($file_path)) {
            return ['ok' => false, 'reason' => 'not_writable'];
        }

        $image_info = @getimagesize($file_path);
        if (!$image_info) {
            return ['ok' => false, 'reason' => 'invalid_image'];
        }

        if (!function_exists('imagecreatefromjpeg') && !function_exists('imagecreatefrompng')) {
            return ['ok' => false, 'reason' => 'gd_missing'];
        }

        $info['webp_support'] = function_exists('imagewebp');

        return array_merge(['ok' => true], $info);
    }

	private function get_unoptimized_images($limit = 10)
	{
		$args = [
			'post_type' => 'attachment',
			'post_mime_type' => ['image/jpeg', 'image/png'],
			'post_status' => 'inherit',
			'posts_per_page' => $limit,
			'fields' => 'ids',
			'no_found_rows' => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
            // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
            'meta_query' => [
                [
                    'key' => '_picvop_bulk_done',
                    'compare' => 'NOT EXISTS'
                ]
            ]
		];

		return (new WP_Query($args))->posts;
	}
}