=== Code1Sprint Banner ===
Contributors: code1sprint
Tags: banner, advertisement, marketing, popup, discount
Requires at least: 5.0
Tested up to: 6.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

A comprehensive banner management plugin for WordPress with support for multiple banner types, locations, A/B testing, and analytics.

== Description ==

Code1Sprint Banner is a powerful and flexible banner management plugin that allows you to create and manage various types of banners on your WordPress website. Whether you want to display advertisements, announcements, or special discount offers, this plugin provides all the tools you need.

Features:

* Multiple banner types (advertisement, discount)
* Flexible positioning options (top, bottom, corners)
* A/B testing capabilities
* Click tracking and analytics
* Customizable animations
* Responsive design
* Support for Persian/Jalali calendar
* Countdown timers for time-limited offers
* Page-specific targeting
* Shortcode support
* Gutenberg block
* Widget support
* Live preview in admin panel
* Comprehensive statistics

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/code1sprint-banner` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress
3. Use the Banners menu item to configure the plugin and create banners

== Frequently Asked Questions ==

= Can I display multiple banners at once? =

Yes, you can display multiple banners in different positions on the same page. You can also set up A/B testing or display them as a slideshow.

= Does it support responsive design? =

Yes, all banners are fully responsive and will adapt to different screen sizes automatically.

= Can I restrict banners to specific pages? =

Yes, you can choose specific pages where each banner should appear. You can also set date/time restrictions for when banners should be displayed.

== Screenshots ==

1. Banner management screen
2. Adding/editing a banner
3. Banner settings
4. Statistics dashboard
5. Frontend banner display

== Changelog ==

= 1.0.0 =
* Initial release

== Upgrade Notice ==

= 1.0.0 =
Initial release

== Usage ==

To display a specific banner using shortcode:
[code1sprint_banner id="3"]

For developers, you can also use the PHP function:
<?php do_action('code1sprint_display_banner', $banner_id); ?>