<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * PICVOP_Media_Hooks
 */
class PICVOP_Media_Hooks {

    private $optimizer;
    private $seo;

    public function __construct() {

        $this->optimizer = new PICVOP_Image_Optimizer();
        $this->seo = new PICVOP_SEO_Generator();

        add_filter('wp_generate_attachment_metadata', [$this, 'handle_metadata_optimization'], 10, 2);

        add_action('picvop_after_image_optimized', [$this, 'run_seo_generator']);

        add_filter('wp_get_attachment_image', [$this, 'render_picture_tag'], 10, 5);
        add_filter('render_block', [$this, 'render_block_picture_tag'], 10, 2);
        add_filter('the_content', [$this, 'wrap_content_images_with_webp'], 20);
        add_filter('widget_text_content', [$this, 'wrap_content_images_with_webp'], 20);
        add_filter('widget_text', [$this, 'wrap_content_images_with_webp'], 20);
    }

    public function wrap_content_images_with_webp($content) {
        $webp_enabled = (bool) get_option('picvop_enable_webp');
        $lazy_loading_enabled = (bool) get_option('picvop_enable_lazy_loading');
        if (!$webp_enabled && !$lazy_loading_enabled) {
            return $content;
        }

        if (stripos($content, '<img') === false) {
            return $content;
        }

        if (!class_exists('DOMDocument')) {
            return $content;
        }

        $previous_errors = libxml_use_internal_errors(true);

        $doc = new DOMDocument();
        $doc->loadHTML('<?xml encoding="utf-8"?>' . $content, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        $imgs = $doc->getElementsByTagName('img');
        $images = [];
        $image_index = 0;

        foreach ($imgs as $img) {
            // Keep the first image eager so a likely above-the-fold/LCP image is not delayed.
            if ($lazy_loading_enabled && $image_index > 0) {
                $img->setAttribute('loading', 'lazy');
            }
            $image_index++;

            $parent = $img->parentNode;
            if ($parent && strtolower($parent->nodeName) === 'picture') {
                continue;
            }

            if ($webp_enabled) {
                $images[] = $img;
            }
        }

        foreach ($images as $img) {
            $html = $doc->saveHTML($img);
            $replacement = $this->render_picture_tag($html, 0, 'full', false, []);

            if ($replacement !== $html) {
                $fragment = $this->create_fragment_from_html($doc, $replacement);
                if ($fragment) {
                    $img->parentNode->replaceChild($fragment, $img);
                }
            }
        }

        $result = $doc->saveHTML();
        libxml_use_internal_errors($previous_errors);

        return preg_replace('/^<\?xml.*?\?>/', '', $result);
    }

    private function create_fragment_from_html(DOMDocument $doc, $html) {
        $fragment = $doc->createDocumentFragment();

        $tmp = new DOMDocument();
        $previous_errors = libxml_use_internal_errors(true);
        $tmp->loadHTML('<?xml encoding="utf-8"?><div>' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_use_internal_errors($previous_errors);

        $container = $tmp->getElementsByTagName('div')->item(0);
        if (!$container) {
            return false;
        }

        foreach ($container->childNodes as $child) {
            $fragment->appendChild($doc->importNode($child, true));
        }

        return $fragment;
    }

    private function get_image_url_from_html($html) {
        $attributes = [
            'src',
            'data-src',
            'data-lazy-src',
            'data-original',
        ];

        foreach ($attributes as $attribute) {
            if (preg_match('/' . preg_quote($attribute, '/') . '=["\']([^"\']+\.(?:jpe?g|png))(?:["\']|\?)/i', $html, $matches)) {
                return $matches[1];
            }
        }

        if (preg_match('/srcset=["\']([^"\']+)["\']/', $html, $matches)) {
            if (preg_match('/\b([^,\s]+?\.(?:jpe?g|png))(?:\?[^,\s]*)?/', $matches[1], $srcset_match)) {
                return $srcset_match[1];
            }
        }

        return '';
    }

    public function render_block_picture_tag($block_content, $block) {
        if (!get_option('picvop_enable_webp')) {
            return $block_content;
        }

        if (empty($block['blockName']) || 'core/image' !== $block['blockName']) {
            return $block_content;
        }

        if (stripos($block_content, '<picture') !== false) {
            return $block_content;
        }

        $attachment_id = !empty($block['attrs']['id']) ? intval($block['attrs']['id']) : 0;
        $size = !empty($block['attrs']['sizeSlug']) ? $block['attrs']['sizeSlug'] : 'full';

        return $this->render_picture_tag($block_content, $attachment_id, $size, false, []);
    }

    public function render_picture_tag($html, $attachment_id, $size, $icon, $attr) {
        if (stripos($html, '<picture') !== false || stripos($html, '<source') !== false) {
            return $html;
        }

        if (!get_option('picvop_enable_webp')) {
            return $html;
        }

        $upload_dir = wp_upload_dir();

        $attached_file = get_attached_file($attachment_id);
        $metadata = wp_get_attachment_metadata($attachment_id);

        $image_url = $this->get_image_url_from_html($html);
        $file_path = '';

        if ($attached_file && is_string($size) && $metadata && !empty($metadata['sizes'][$size]['file'])) {
            $size_file = $metadata['sizes'][$size]['file'];
            $file_path = dirname($attached_file) . DIRECTORY_SEPARATOR . $size_file;

            if (empty($image_url)) {
                $src = wp_get_attachment_image_src($attachment_id, $size);
                if (!empty($src[0])) {
                    $image_url = $src[0];
                }
            }
        }

        if (empty($file_path) && !empty($image_url)) {
            $base_url = set_url_scheme($upload_dir['baseurl']);
            $current_url = set_url_scheme($image_url);
            $file_path = str_replace($base_url, $upload_dir['basedir'], $current_url);
        }

        if (empty($file_path) || !file_exists($file_path)) {
            return $html;
        }

        $image_info = @getimagesize($file_path);
        if ($this->optimizer->should_skip_webp($file_path, $image_info)) {
            return $html;
        }

        $webp_path = preg_replace('/\.(jpe?g|png)$/i', '.webp', $file_path);
        if (!file_exists($webp_path)) {
            $webp_path = $this->optimizer->ensure_webp($file_path);
        }

        if (empty($webp_path) || !file_exists($webp_path)) {
            return $html;
        }

        if (!empty($image_url)) {
            $webp_url = preg_replace('/\.(jpe?g|png)(\?[^#\s]*)?$/i', '.webp$2', $image_url);
        } else {
            $relative = str_replace($upload_dir['basedir'], '', $webp_path);
            $webp_url = $upload_dir['baseurl'] . $relative;
        }

        $source_attrs = '';
        if (preg_match('/srcset=["\']([^"\']+)["\']/', $html, $ss)) {
            $img_srcset = $ss[1];

            $webp_srcset = preg_replace_callback('/\b([^,\s]+?\.(?:jpe?g|png))(?:\?[^,\s]*)?(\s*\d+[wx])?/', function ($m) {
                $url = preg_replace('/\.(jpe?g|png)(\?[^#\s]*)?$/i', '.webp$2', $m[1]);
                $desc = isset($m[2]) ? $m[2] : '';
                return $url . $desc;
            }, $img_srcset);

            $source_attrs .= ' srcset="' . esc_attr($webp_srcset) . '"';
        } else {
            $source_attrs .= ' srcset="' . esc_url($webp_url) . '"';
        }

        if (preg_match('/sizes=["\']([^"\']+)["\']/', $html, $sz)) {
            $source_attrs .= ' sizes="' . esc_attr($sz[1]) . '"';
        }

        $source = '<source type="image/webp"' . $source_attrs . '>';

        return '<picture>' . $source . $html . '</picture>';
    }

    public function handle_metadata_optimization($metadata, $attachment_id) {
        if (!get_option('picvop_enable_auto_opt')) {
            return $metadata;
        }

        $file_path = get_attached_file($attachment_id);
        if (!$file_path) {
            return $metadata;
        }

        // Optimize Original Full Size
        $this->optimizer->optimize_image($file_path);

        // Optimize all generated thumbnails
        if (!empty($metadata['sizes'])) {
            $base_dir = dirname($file_path);
            foreach ($metadata['sizes'] as $size) {
                if (isset($size['file'])) {
                    $size_path = $base_dir . DIRECTORY_SEPARATOR . $size['file'];
                    $this->optimizer->optimize_image($size_path);
                }
            }
        }

        update_post_meta($attachment_id, '_picvop_optimized', 1);
        do_action('picvop_after_image_optimized', $attachment_id);

        return $metadata;
    }

    public function run_seo_generator($attachment_id) {
        if (!get_option('picvop_enable_seo')) {
            return;
        }
        
        $file_path = get_attached_file($attachment_id);
        if (!$file_path || !file_exists($file_path)) {
            return;
        }

        $this->seo->generate($attachment_id, $file_path);
    }
}
