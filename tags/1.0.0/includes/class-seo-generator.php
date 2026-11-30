<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * PICVOP_SEO_Generator
 */
class PICVOP_SEO_Generator {

    public function generate($attachment_id, $file_path) {

        $current_alt = get_post_meta($attachment_id, '_wp_attachment_image_alt', true);
        $attachment = get_post($attachment_id);
        $current_title = $attachment ? $attachment->post_title : '';

        // Get Context: Is this image attached to a specific post?
        $parent_id = $attachment ? $attachment->post_parent : 0;
        $context_title = '';
        if ($parent_id > 0) {
            $parent_post = get_post($parent_id);
            $context_title = $parent_post ? $parent_post->post_title : '';
        }

        $file_name = basename($file_path);
        $name_without_ext = pathinfo($file_name, PATHINFO_FILENAME);

        // Only generate Alt text if it is currently empty
        if (empty($current_alt)) {
            $alt_text = $this->generate_smart_alt_text($name_without_ext, $context_title);
            update_post_meta($attachment_id, '_wp_attachment_image_alt', $alt_text);
            update_post_meta($attachment_id, '_picvop_alt_text', $alt_text);
        }

        // Only generate Title if it is currently empty or matches default attachment naming
        if (empty($current_title) || $current_title === $name_without_ext) {
            $seo_title = $this->generate_title($name_without_ext);
            wp_update_post([
                'ID' => $attachment_id,
                'post_title' => $seo_title
            ]);
            update_post_meta($attachment_id, '_picvop_seo_title', $seo_title);
        }
    }

    private function generate_smart_alt_text($name, $context = '') {
        $text = str_replace(['-', '_'], ' ', $name);
        $text = trim(preg_replace('/\s+/', ' ', $text));
        $text = ucwords($text);

        // If we have post context, append it to make the ALT text unique to the page
        if (!empty($context) && stripos($text, $context) === false) {
            $text .= ' - ' . $context;
        }

        return $text;
    }

    private function generate_title($name) {
        $text = str_replace(['-', '_'], ' ', $name);
        $text = trim(preg_replace('/\s+/', ' ', $text));
        $text = ucwords($text);

        return $text;
    }
}