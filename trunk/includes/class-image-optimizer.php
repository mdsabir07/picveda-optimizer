<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * PICVOP_Image_Optimizer
 */
class PICVOP_Image_Optimizer {

    public function optimize_image($file_path) {
        global $wp_filesystem;

        if (empty($wp_filesystem)) {
            require_once ABSPATH . 'wp-admin/includes/file.php';
            WP_Filesystem();
        }

        if (!$wp_filesystem->exists($file_path) || !$wp_filesystem->is_writable($file_path)) {
            return false;
        }

        $image_info = getimagesize($file_path);

        if (!$image_info) {
            return false;
        }

        // Apply the same safeguards to upload, bulk, and on-demand conversions.
        if ($this->should_skip_webp($file_path, $image_info)) {
            return false;
        }

        $mime = $image_info['mime'];

        switch ($mime) {

            case 'image/jpeg':
                $image = imagecreatefromjpeg($file_path);
                break;

            case 'image/png':
                $image = imagecreatefrompng($file_path);
                break;

            default:
                return false;
        }

        if (!$image) {
            return false;
        }

        $jpeg_quality = 80;
        $png_compression = 6;

        if ($mime === 'image/jpeg') {

            imagejpeg($image, $file_path, $jpeg_quality);

        } elseif ($mime === 'image/png') {

            imagealphablending($image, false);
            imagesavealpha($image, true);
            imagepng($image, $file_path, $png_compression);
        }

        imagedestroy($image);

        $enable_webp = get_option('picvop_enable_webp');

        if ($enable_webp) {
            $webp_path = $this->convert_to_webp($file_path, $mime);
        } else {
            $webp_path = false;
        }

        return $webp_path ? $webp_path : $file_path;
    }

    public function ensure_webp($file_path) {
        if (empty($file_path) || !file_exists($file_path)) {
            return false;
        }

        $image_info = @getimagesize($file_path);
        if (!$image_info) {
            return false;
        }

        $mime = $image_info['mime'];
        if (!in_array($mime, ['image/jpeg', 'image/png'], true)) {
            return false;
        }

        if ($this->should_skip_webp($file_path)) {
            return false;
        }

        $webp_path = preg_replace('/\.(jpe?g|png)$/i', '.webp', $file_path);
        if (file_exists($webp_path)) {
            return $webp_path;
        }

        return $this->convert_to_webp($file_path, $mime);
    }

    public function should_skip_webp($file_path, $image_info = null) {

        if (!$image_info) {
            $image_info = @getimagesize($file_path);
        }

        // Keep the existing smart-skip behavior consistent on every conversion path.
        if ($image_info && ($image_info[0] < 50 || $image_info[1] < 50)) {
            return true;
        }

        $filename = basename($file_path);
        $lower_filename = strtolower($filename);
        if (strpos($lower_filename, 'logo') !== false || strpos($lower_filename, 'icon') !== false) {
            return true;
        }

        $skip_list = get_option('picvop_skip_images');

        if (empty($skip_list)) {
            return false;
        }

        $skip_items = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $skip_list)));
        foreach ($skip_items as $skip_item) {
            $skip_item = strtolower(basename($skip_item));
            if (strtolower($filename) === $skip_item) {
                return true;
            }

            // Also match WordPress derivative names such as logo-150x150.png.
            $stem = pathinfo($skip_item, PATHINFO_FILENAME);
            $extension = pathinfo($skip_item, PATHINFO_EXTENSION);
            if ($stem !== '' && $extension !== '' && preg_match(
                '/^' . preg_quote($stem, '/') . '(?:-scaled)?(?:-\\d+x\\d+)?\\.' . preg_quote($extension, '/') . '$/i',
                $filename
            )) {
                return true;
            }
        }

        return false;
    }

    private function convert_to_webp($file_path, $mime) {

        global $wp_filesystem;

        if (empty($wp_filesystem)) {
            require_once ABSPATH . 'wp-admin/includes/file.php';
            WP_Filesystem();
        }

        if (!function_exists('imagewebp')) {
            return false;
        }

        if ($mime === 'image/jpeg') {
            $image = imagecreatefromjpeg($file_path);
        } elseif ($mime === 'image/png') {
            $image = imagecreatefrompng($file_path);

            imagepalettetotruecolor($image);
            imagealphablending($image, false);
            imagesavealpha($image, true);
        } else {
            return false;
        }

        if (!$image) {
            return false;
        }

        $webp_path = preg_replace('/\.(jpe?g|png)$/i', '.webp', $file_path);

        if ($wp_filesystem->exists($webp_path)) {
            imagedestroy($image);
            return $webp_path;
        }

        $quality = 80;

        $result = imagewebp($image, $webp_path, $quality);

        if (is_resource($image) || (PHP_VERSION_ID >= 80000 && $image instanceof \GdImage)) {
            imagedestroy($image);
        }

        return ($result && $wp_filesystem->exists($webp_path)) ? $webp_path : false;
    }
}
