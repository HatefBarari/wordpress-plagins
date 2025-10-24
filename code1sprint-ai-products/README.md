=== Code1Sprint AI Products ===
Contributors: code1sprint
Tags: woocommerce, products, api, ecommerce, ai, import
Requires at least: 5.0
Tested up to: 6.4
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A powerful WordPress plugin for managing AI products with WooCommerce integration, API connectivity, and advanced notification system.

== Description ==

Code1Sprint AI Products is a comprehensive WordPress plugin designed for e-commerce websites that need to manage and display products from external APIs. The plugin seamlessly integrates with WooCommerce to provide a complete product management solution.

= Key Features =

* **API Integration**: Connect to external APIs to fetch product data
* **WooCommerce Integration**: Import products directly to your WooCommerce store
* **Product Banner**: Display products in customizable carousel, grid, or list formats
* **Security Notifications**: Get notified when the plugin is activated/deactivated
* **Advanced Filtering**: Filter products by category, price range, and more
* **Responsive Design**: Mobile-friendly interface for all devices
* **Caching System**: Optimized performance with intelligent caching
* **Admin Dashboard**: Comprehensive admin interface for easy management

= Use Cases =

* E-commerce websites selling products from multiple sources
* Affiliate marketing sites displaying products from various APIs
* Product showcase websites with dynamic content
* WooCommerce stores needing automated product imports

= Security Features =

* Secure API communication with timeout and error handling
* HMAC-based security hashing for notifications
* Input sanitization and validation
* Nonce verification for all forms
* User capability checks

= Technical Requirements =

* WordPress 5.0 or higher
* PHP 7.4 or higher
* WooCommerce plugin (for product import functionality)
* cURL extension enabled
* JSON extension enabled

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/code1sprint-ai-products/` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress
3. Navigate to 'AI Products' in your WordPress admin menu
4. Configure your API settings and banner preferences
5. Use the `[ai_products_banner]` shortcode to display products on your pages

== Frequently Asked Questions ==

= Does this plugin work without WooCommerce? =

The plugin will work for displaying products from APIs, but the import functionality requires WooCommerce to be installed and activated.

= Can I use my own API? =

Yes! The plugin allows you to configure any API URL in the settings. It's designed to work with REST APIs that return product data in JSON format.

= Is the plugin secure? =

Yes, the plugin includes multiple security features including input sanitization, nonce verification, capability checks, and secure API communication.

= Can I customize the product display? =

Absolutely! The plugin offers three display styles (carousel, grid, list) and extensive customization options through the admin settings.

= Does the plugin send notifications? =

Yes, the plugin sends secure notifications when activated or deactivated, including site information and security hashes.

== Screenshots ==

1. Admin Dashboard - Main products management interface
2. Banner Settings - Configure how products are displayed
3. Product Import - Import products to WooCommerce
4. Frontend Display - Products shown in carousel format
5. API Configuration - Set up external API connections

== Changelog ==

= 1.0.0 =
* Initial release
* API integration with external product sources
* WooCommerce product import functionality
* Product banner with carousel, grid, and list layouts
* Security notification system
* Admin dashboard with filtering and management tools
* Responsive design for all devices
* Caching system for optimal performance

== Upgrade Notice ==

= 1.0.0 =
Initial release of Code1Sprint AI Products plugin.

== Technical Details ==

= File Structure =

```
code1sprint-ai-products/
├── code1sprint-ai-products.php (Main plugin file)
├── admin/
│   ├── admin-page.php (Main admin interface)
│   └── banner-settings.php (Banner configuration)
├── includes/
│   ├── api-handler.php (API communication)
│   └── importer.php (WooCommerce integration)
├── services/
│   └── notification.php (Notification system)
├── templates/
│   └── products-banner.php (Frontend display template)
├── assets/
│   ├── css/
│   │   ├── style.css (Frontend styles)
│   │   └── admin.css (Admin styles)
│   └── js/
│       ├── script.js (Frontend JavaScript)
│       └── admin.js (Admin JavaScript)
└── readme.txt (This file)
```

= Hooks and Filters =

The plugin provides several hooks for developers:

* `ai_products_before_product_display` - Before product banner is rendered
* `ai_products_after_product_display` - After product banner is rendered
* `ai_products_product_imported` - When a product is successfully imported
* `ai_products_api_response` - Filter API response data
* `ai_products_banner_settings` - Filter banner settings

= Shortcode Parameters =

The `[ai_products_banner]` shortcode accepts the following parameters:

* `limit` - Number of products to display (default: 5)
* `category` - Filter by category name
* `show_price` - Show/hide prices (true/false)

Example: `[ai_products_banner limit="10" category="electronics" show_price="true"]`

= API Integration =

The plugin is designed to work with APIs that return product data in the following format:

```json
[
  {
    "id": 1,
    "title": "Product Title",
    "description": "Product Description",
    "price": 29.99,
    "category": "Electronics",
    "image": "https://example.com/image.jpg",
    "rating": {
      "rate": 4.5,
      "count": 120
    }
  }
]
```

= Security Features =

* HMAC-SHA256 hashing for secure notifications
* Input sanitization using WordPress functions
* Nonce verification for all forms
* Capability checks for admin functions
* Secure API communication with timeout handling
* SQL injection prevention

= Performance Optimizations =

* Intelligent caching system with configurable duration
* Lazy loading for images
* Minified CSS and JavaScript
* Optimized database queries
* Transient API for caching

= Browser Support =

* Chrome 60+
* Firefox 55+
* Safari 12+
* Edge 79+
* Internet Explorer 11 (limited support)

== Support ==

For support, feature requests, or bug reports, please contact us at:

* Website: https://code1sprint.com
* Email: support@code1sprint.com
* Documentation: https://code1sprint.com/docs/ai-products

== Privacy Policy ==

This plugin does not collect or store personal data. API communications are handled securely and no user information is transmitted to third parties except for the configured API endpoints.

== Credits ==

* Swiper.js for carousel functionality
* WordPress REST API for WooCommerce integration
* jQuery for enhanced user interactions

== License ==

This plugin is licensed under the GPL v2 or later.

== Copyright ==

Copyright 2024 Code1Sprint. All rights reserved.
