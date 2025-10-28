=== Dynamic Menu Product Categories ===
Contributors: abuayesh, Sepehr Zekavat
Tags: woocommerce, menu, categories, navigation, product categories
Requires at least: 5.8
Requires PHP: 7.4
WC requires at least: 6.0
Tested up to: 6.6
Stable tag: 1.1
License: GPL v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Short Description: A plugin that dynamically adds WooCommerce product categories to your selected menus with enhanced performance and security.

== Description ==

"Dynamic Menu Product Categories" is a plugin designed to enhance user experience on WooCommerce sites by automatically adding product categories to specific menus. This plugin allows stores to dynamically display product categories, making it easier for customers to navigate and find the products they're looking for quickly and efficiently.

Key Features:
* Automatically sync product categories with selected menus
* Bulk import existing categories with preserved hierarchy
* Performance optimized with caching system
* Rate limiting to prevent server overload
* Secure implementation with proper permission checks
* Support for nested categories (parent-child relationships)
* Easy-to-use admin interface

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/dynamic-menu-product-categories` directory.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Go to 'Settings' > 'Dynamic Menu Product Categories' to configure.

== Frequently Asked Questions ==

= What does this plugin do? =

This plugin automatically adds WooCommerce product categories to your selected navigation menus, enhancing user navigation and improving the shopping experience. It now includes performance optimizations for large stores and improved security measures.

= How do I configure the plugin? =

After activating the plugin, navigate to 'Settings' > 'Dynamic Menu Product Categories' and select the menus where you want the product categories to appear. Save your changes to apply the settings.

= How can I add all my existing product categories to a menu? =

1. Go to Settings > Dynamic Menu Categories
2. Select the menu(s) where you want to add categories
3. Save your changes
4. Click the "Import All Categories" button below the settings
5. The plugin will automatically add all categories while maintaining their hierarchy

= Does it maintain the category hierarchy? =

Yes! When using either the automatic sync or bulk import feature, the plugin preserves the parent-child relationships of your categories in the menu structure.

= Will this plugin slow down my site? =

No, the plugin is optimized for performance with:
* Built-in caching system
* Rate limiting for updates
* Efficient category processing
* Smart duplicate checking


== Credits ==

Original developer: Pal Code

Contributors:
* abuayesh — original contributor listed in the earlier release
* Sepehr Zekavat — implemented modern compatibility and security updates (PHP/WordPress/WooCommerce version checks), added object caching and rate-limiting for menu updates, implemented a bulk "Import All Categories" feature that preserves parent-child hierarchy when importing categories into selected menus, improved admin UI and readme documentation, and performed general code hardening and modernisation.

License recommendation for GitHub:
This plugin was released on the WordPress.org repository under "GPL v2 or later". For publishing this code on GitHub, use the GNU General Public License v2 or later (SPDX: GPL-2.0-or-later). Include a `LICENSE` file with that identifier (or the full GPL text) to make the license clear on GitHub.

= What are the system requirements? =

The plugin requires:
* PHP 7.4 or higher
* WordPress 5.8 or higher
* WooCommerce 6.0 or higher

= Is this plugin suitable for large stores with many categories? =

Yes! Version 1.1 includes performance optimizations such as caching and rate limiting, making it suitable for stores with large numbers of product categories.

= How does the plugin handle menu updates? =

The plugin now includes smart caching and rate limiting to prevent server overload when updating menus. Changes to categories are processed efficiently and updates are properly queued.

== Changelog ==

= 1.1 =
* Added new bulk import feature for existing categories
* Added compatibility checks for PHP 7.4+, WordPress 5.8+, and WooCommerce 6.0+
* Implemented performance improvements with WordPress object caching
* Added rate limiting for menu updates to prevent server overload
* Enhanced security with improved nonce verification
* Added proper capability checks
* Improved error handling and user notifications
* Updated to modern WordPress coding standards
* Added performance optimization for large category structures
* Added support for preserving category hierarchy in bulk import
* Added new admin interface for bulk category import
* Improved feedback messages for successful/failed operations

= 1.0 =
* Initial release.

== Upgrade Notice ==

= 1.1 =
This update includes important security improvements, performance optimizations, and compatibility updates. Requires PHP 7.4+, WordPress 5.8+, and WooCommerce 6.0+.

= 1.0 =
* First stable release.
