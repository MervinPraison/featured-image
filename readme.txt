=== Featured Image ===
Contributors: mervinpraison
Donate link: https://mer.vin
Tags: featured-image, widget, shortcode, image, seo
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add featured image to any part of the website, on each individual post/page. Very Easy to Implement. Shortcode and widget available.

== Description ==

Add featured image to any part of the website, on each individual post/page. Very Easy to Implement. Provides you with a featured image shortcode `[featured-img]`, template function, and Featured Image widget.

Paste the Code or the Shortcode on any part of the website.

* Very Easy to implement.
* Simple Shortcode Available
* Easy code Implementation inside loop and outside loop.
* Widget Available
* Featured Image Caption

[WordPress Featured Image](https://mer.vin/wordpress-featured-image) Documentation By [Mervin](https://mer.vin/) Praison

== Installation ==

= Step 1 =

1. Download the zip file
2. Extract the contents
3. Upload the folder `featured-image` to your WP plugin folder `/wp-content/plugins/` directory
4. Go to Plugins > Plugins, and activate the plugin

= Step 2 =

* Use this shortcode `[featured-img]` on your page/post content.
* Use this shortcode `[featured-img-caption]` on your page/post content for caption
* Use this Code on your template inside loop: `<?php if ( function_exists('get_featured_img') ) get_featured_img(); ?>`

== Frequently Asked Questions ==

= What is its Shortcode? =
`[featured-img]` and `[featured-img-caption]`

== Screenshots ==

1. Featured Image area

== Changelog ==

= 2.2.1 =
* Compatibility: Tested up to WordPress 7.2 and PHP 7.4–8.5
* Security: Added direct-access `ABSPATH` guard and `wp_kses_post()` output escaping
* Improved: Added null `$post` / missing thumbnail guards to prevent PHP 8 warnings
* Improved: Replaced uncached `get_posts()` lookup with `wp_get_attachment_caption()`
* Improved: Deferred widget registration to `widgets_init` hook and added `FEATURED_IMAGE_VERSION` constant
* Packaging: Added `.distignore` and consolidated duplicate changelog sections in `readme.txt`

= 2.2 =
* Security: Fixed Stored Cross-Site Scripting (XSS) vulnerability in image alt text and URLs (CVE-2025-12019)
* Security: Added proper output escaping using `esc_url()` and `esc_attr()`
* Security: Added `wp_kses_post()` sanitization for caption output
* Fixed: Added missing `global $post` declaration in caption function
* Fixed: Improved error handling in caption function
* Improved: Code formatting and WordPress coding standards compliance

= 2.1 =
* global `$post` fix

= 2.0 =
* Added Featured Image Caption
* Added Alt Text for images
* Fixed Bugs

= 1.0 =
* Shortcode was created
* Code inside loop of the template
* Widget was created

== Upgrade Notice ==

= 2.2.1 =
WordPress 7.2 and PHP 8.5 compatibility, security hardening, and packaging fixes.

= 2.2 =
CRITICAL SECURITY UPDATE: Fixes XSS vulnerability (CVE-2025-12019). Please update immediately.

= 2.1 =
Minor global $post fix

= 1.0 =
Created the shortcode, widget and the php code
