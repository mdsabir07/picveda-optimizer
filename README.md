# PicVeda Optimizer

![Plugin Version](https://img.shields.io/badge/Version-1.0.2-orange)
![WordPress Compatibility](https://img.shields.io/badge/WordPress-5.8%20--%207.1.5-blue)
![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-purple)
![License](https://img.shields.io/badge/License-GPL%20v2%2B-green)

A lightweight, 100% local image optimization and SEO automation plugin built for developers, WooCommerce stores, and performance-focused WordPress websites.

---

## Overview

**PicVeda Optimizer** compresses images, converts JPEG and PNG uploads to WebP, and automatically generates context-aware image ALT text and titles directly on your own WordPress server using native WordPress and PHP image functions.

Unlike cloud-based image optimizers, PicVeda requires **no external APIs, no monthly credit limits, no remote processing, and no third-party data transfers** — keeping your media library fast, private, and under your complete control.

---

## Key Features

* **100% Local Processing:** Optimize images directly on your own server without external APIs, monthly limits, remote servers, or third-party data transfers.
* **Context-Aware SEO Automation:** Automatically generate SEO-friendly image ALT text and image titles based on the post, page, or product context where the image is attached.
* **Smart Skipping Engine:** Prevents unnecessary optimization of tiny decorative assets such as icons, logos, emojis, and very small images to preserve visual crispness, plus custom skip list support for selected filenames.
* **Automatic WebP Conversion:** Generate quality-80 WebP versions of uploaded JPEG and PNG images to boost Core Web Vitals and cut bandwidth usage.
* **Optional Native Lazy Loading:** Enable native browser lazy loading for content and widget images after the first image, while leaving WordPress's handling of generated images intact.
* **Bulk Optimization Tool:** Optimize existing Media Library images and generated thumbnail sizes with built-in progress tracking.
* **WooCommerce Ready:** Full support for WooCommerce product images and generated store thumbnail sizes.
* **Privacy & Performance Focused:** Zero external services, tracking scripts, or API keys — built with a lightweight, modular architecture following WordPress coding standards.
* **Translation Ready:** Includes full internationalization support and language template files (`.pot`).

---

## Included Features at a Glance

* Automatic image compression on upload
* Quality-80 WebP conversion for JPEG and PNG images
* Context-aware SEO image ALT text generation
* Context-aware SEO image title generation
* Bulk optimization for existing Media Library images
* Custom filename skip list & smart small-image skipping
* WooCommerce product image & thumbnail support
* Optional native browser lazy loading
* Modular, WordPress coding standards-compliant codebase

---

## Requirements

| Requirement | Version |
| :--- | :--- |
| WordPress | 5.8 or higher (Tested up to 7.1.5) |
| PHP | 7.4 or higher (GD or Imagick with WebP support) |
| WooCommerce | Optional (Full product gallery & thumbnail support) |

---

## Installation

### Method 1 — WordPress Dashboard

1. Go to **Plugins → Add New** in your WordPress admin dashboard.
2. Search for **PicVeda Optimizer**.
3. Click **Install Now** and then **Activate**.

### Method 2 — Manual Installation

1. Download the plugin from [WordPress.org](https://wordpress.org/plugins/picveda-optimizer/).
2. Upload the `picveda-optimizer` folder to: /wp-content/plugins/picveda-optimizer/
3. Activate the plugin from the **Plugins** screen in WordPress.

---

## Frequently Asked Questions

### Does PicVeda support existing images?

Yes. Use the built-in **Bulk Optimization** tool in the PicVeda Optimizer dashboard to compress and convert existing Media Library images with live progress tracking.

### Does the plugin require an API key?

No. All compression, WebP conversion, and SEO metadata generation run 100% locally on your server using native WordPress and PHP image libraries.

### Does the plugin support WooCommerce?

Yes. PicVeda Optimizer supports WooCommerce product images, galleries, and generated thumbnail sizes.

### Does the plugin remove original images?

No. PicVeda keeps your original files intact and safely generates optimized and WebP versions alongside them.

### Can specific images be skipped?

Yes. PicVeda's Smart Skipping Engine automatically skips tiny decorative icons and logos, and you can also configure a custom skip list for specific filenames.

### Does the plugin automatically generate ALT text?

Yes. PicVeda uses Context-Aware SEO Automation to generate relevant ALT text and image titles from the post, page, or product where the image is attached.

### Is the plugin compatible with caching plugins and CDNs?

Yes. PicVeda works alongside standard WordPress page caching plugins (such as WP Super Cache and WP Fastest Cache) and CDNs.

---

## Support & Supporter Preset Packs

If **PicVeda Optimizer** helps speed up your WordPress or WooCommerce websites, consider supporting ongoing development:

* **WordPress.org Plugin Page:** [PicVeda Optimizer](https://wordpress.org/plugins/picveda-optimizer/)
* **Support Forum:** [WordPress.org Support](https://wordpress.org/support/plugin/picveda-optimizer/)
* **Supporter Preset Packs:** [Donate to this plugin](https://plugins.coderdevsbd.com/?support=1)

---

## Contributing

Bug reports, feature ideas, and pull requests are welcome. Feel free to open an [Issue](https://github.com/mdsabir07/picveda-optimizer/issues) or submit a [Pull Request](https://github.com/mdsabir07/picveda-optimizer/pulls).

---

## License

This plugin is licensed under the **GPL v2 or later** — [https://www.gnu.org/licenses/gpl-2.0.html](https://www.gnu.org/licenses/gpl-2.0.html).

---

## Author

Developed by **[Sabirul Islam (mdsabir07)](https://profiles.wordpress.org/mdsabir07/)** · WordPress.org Committer: `msitheme`

⭐ If this plugin helps you, consider giving the repository a star!