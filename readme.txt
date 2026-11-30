=== Retailers Management for WooCommerce ===
Contributors: FlexaTech
Tags: woocommerce, retailers, stores, dealers, product retailers
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.12
License: GPL v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Easily manage retailers, assign them to WooCommerce products, and display retailer information directly on product pages.

== Description ==

**Retailers Management for WooCommerce** helps you manage a network of retailers or dealers and associate them with WooCommerce products.

With this plugin, you can:

* Create and manage retailers as a custom post type
* Assign retailers to WooCommerce products
* Display retailer information on product pages
* Store detailed retailer data such as logo, phone, email, and address
* Filter retailers by status and type
* Manage retailers directly from the WordPress admin

This plugin is designed to be lightweight, secure, and fully compatible with WooCommerce.

This plugin uses modern JavaScript tooling to build its admin and frontend assets.

The complete, human-readable source code for all JavaScript and CSS files included in this plugin is publicly available and maintained at:

https://github.com/flexatech/retailers-management-for-woocommerce

== External services ==

Your retailer data, product assignments, and settings stay in your own WordPress installation. Everyday admin and frontend requests go only to your site's own WordPress REST API (via `rest_url()`), authenticated with a WordPress nonce. No third-party fonts, maps, tile servers, CDNs, analytics, or tracking scripts are used, and all JavaScript and CSS are bundled and served locally from this plugin. The complete, human-readable source for the bundled scripts is available at https://github.com/flexatech/retailers-management-for-woocommerce

The plugin makes one kind of outbound request, and only in the admin, described below.

= Deactivation feedback (Flexa Product Intelligence) =

When you go to deactivate Retailers Management for WooCommerce on the Plugins screen, a short optional survey asks why. This is served by Flexa's product intelligence service at https://product-intelligence.flexacommerce.com. It runs only on `wp-admin/plugins.php`, never on the front end, and never blocks or delays deactivation.

What is sent, and when:

* On opening the Plugins screen: a request to `/api/v1/config` (product slug and tier) to load the survey configuration. Cached for 6 hours.
* When you deactivate or interact with the survey: the reason you pick and any optional message you type, sent to `/api/v1/deactivations`, `/api/v1/events`, `/api/v1/feedback`, `/api/v1/feature-requests`, and `/api/v1/recovery-events`.

Every request includes an anonymous per-site identifier (a random UUID), the plugin version and tier, and by default your WordPress/PHP version and locale. No email, site domain, user identity, or raw IP is collected. You can disable the whole survey with `add_filter( 'retailers-management-for-woocommerce/deactivation_survey/enabled', '__return_false' );`.

Service terms and privacy policy: https://flexacommerce.com/pages/terms and https://flexacommerce.com/pages/privacy

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/retailers-management-for-woocommerce` directory, or install the plugin through the WordPress Plugins screen.
2. Activate the plugin through the **Plugins** screen in WordPress.
3. Make sure WooCommerce is installed and activated.

== Frequently Asked Questions ==

= Does this plugin require WooCommerce? =
Yes. WooCommerce must be installed and activated for this plugin to work.

= Will my data be deleted if I deactivate the plugin? =
No. Deactivating the plugin will not remove any data.

= Is this plugin compatible with PHP 8? =
Yes. The plugin is compatible with PHP 8.0 and newer versions.

= Does this plugin use any third-party services? =
Only one, and only in the admin: an optional deactivation feedback survey. If you deactivate the plugin, a short survey asks why so we know what to improve. It is admin-only, never blocks deactivation, and can be turned off with a filter. Everything else stays on your own site's REST API and all scripts/styles are bundled locally. See the "External services" section above for details.

== Screenshots ==

1. Retailers management screen in the WordPress admin
2. Assigning retailers to WooCommerce products
3. Retailer information displayed on the product page
4. Add/Edit retailer in admin page
5. Manage retailer type
6. Live preview in admin

== Changelog ==

= 1.0.12 =
* Tested with WordPress 7.2.
* Improvement: when several Flexa plugins are active, the deactivation survey now loads from the newest bundled copy of its library instead of whichever plugin loaded first. The bundled library is updated to 1.1.0.

= 1.0.11 =
* New: an optional deactivation feedback survey. If you deactivate the plugin, a short survey asks why, so we know what to improve. It is entirely optional, admin-only, and never blocks or delays deactivation. See the External services section for exactly what is sent and how to turn it off.

= 1.0.10 =
* Tested up to WordPress 7.1

= 1.0.9 =
* Fixed: Administrators were blocked from the Retailers admin page and other manage_options screens with "Sorry, you are not allowed to access this page." The retailer post type no longer remaps the edit_post/delete_post meta capabilities to manage_options, which had inadvertently turned manage_options into a meta capability site-wide. Admin-only access to retailer data is unchanged.
* Security: Prefixed the retailer type term-meta keys (status, color, icon) to avoid collisions with other plugins; a one-time migration copies existing data to the new keys automatically on update

= 1.0.8 =
* Security: Retailer contact details (email, phone) and precise coordinates are no longer exposed in the storefront page source; only the fields shown on the product page are output, and only for retailers assigned to that product
* Security: Retailer records and retailer types can now be managed only by administrators and are no longer editable through the core REST API or classic post UI
* Security: Prefixed all retailer post-meta keys to avoid collisions with other plugins; a one-time migration copies existing data to the new keys automatically on update

= 1.0.7 =
* Changed: Raised minimum required WordPress version to 5.0
* Removed: Support tab from the admin Settings screen

= 1.0.6 =
* Tested up to WordPress 7.0
* Security: Added direct-access (ABSPATH) guard to all plugin PHP files
* Fixed: Development-only assets no longer included in the production build
* Improved: Moved the admin menu below Settings instead of competing with core menu items

= 1.0.5 =
* Fix: Do not display the number of products per retailer in the admin panel.

= 1.0.4 =
* Removed: OpenStreetMap address autocomplete and map position display in admin; address is now a plain text field

= 1.0.3 =
* Clean up: Removed Dashboard menu and page from admin
* Clean up: Removed Modal Popup, Store Locator, and Card Grid display modes (admin and frontend); only Classic List is supported
* Clean up: Default display mode is list when none is set; settings merged with defaults for consistent behavior
* Clean up: Excluded hidden files from plugin zip (WordPress.org compatibility)
* Clean up: Added translators comment for placeholder in admin notice (I18n compliance)

= 1.0.2 =
* Fixed: Correct Contributors
* Fixed: Missing permission_callback in REST API Route

= 1.0.1 =
* Security: Added comprehensive input sanitization for all REST API endpoints
* Security: Fixed settings and product retailers data sanitization
* Security: Improved output escaping throughout the plugin
* Removed: All Pro version code and upgrade prompts
* Removed: Click tracking functionality
* Added: Requires Plugins header for WooCommerce dependency
* Added: Comprehensive OpenStreetMap API documentation
* Fixed: Domain Path header now points to existing languages directory
* Fixed: Development mode constant removed from production code
* Improved: Code compliance with WordPress Plugin Guidelines

= 1.0.0 =
* Initial release

== Upgrade Notice ==

= 1.0.12 =
Tested with WordPress 7.2, plus a small fix to how the deactivation survey library loads alongside other Flexa plugins.

= 1.0.11 =
Adds an optional, admin-only deactivation feedback survey. It never blocks deactivation and can be turned off with a filter. See the External services section for what is sent.

= 1.0.5 =
Fix: Do not display the number of products per retailer in the admin panel.

= 1.0.0 =
Initial release.
