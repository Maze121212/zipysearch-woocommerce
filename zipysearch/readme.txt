=== ZipySearch - Intelligent Search for WooCommerce ===
Contributors: zipysearch
Tags: search, woocommerce, autocomplete, filters, analytics
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.1
WC requires at least: 8.0
WC tested up to: 9.5
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Replace WooCommerce native search with ZipySearch featuring intelligent autocomplete, filters, and analytics.

== Description ==

ZipySearch is an intelligent search engine that replaces your WooCommerce native search with a powerful, fast, and feature-rich search experience.

= Features =

* **Intelligent Autocomplete** - Show relevant suggestions as customers type
* **Faceted Search** - Filter by brand, category, price, color, and more
* **Typo Tolerance** - Find products even with spelling mistakes
* **Analytics Dashboard** - Track what customers are searching for
* **Conversion Tracking** - Measure how search impacts sales
* **Easy Integration** - One-click setup, works with any theme
* **Variable Products Support** - Index all product variations
* **Multi-language Ready** - Works with WPML and Polylang

= Compatibility =

* **HPOS Compatible** - Fully compatible with WooCommerce High-Performance Order Storage
* **Block Editor Compatible** - Works with WooCommerce Cart and Checkout blocks
* **Classic and Block Themes** - Compatible with both classic and block-based themes

= Requirements =

* WordPress 6.0 or higher
* WooCommerce 8.0 or higher
* PHP 7.4 or higher
* A ZipySearch account (sign up at https://search.zipybot.com)

== Installation ==

1. Upload the `zipysearch` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to WooCommerce > ZipySearch to configure
4. Enter your ZipySearch Account ID and API Key
5. Save settings - your products will be automatically exported

== Frequently Asked Questions ==

= Where do I get my Account ID and API Key? =

Sign up for a ZipySearch account at https://search.zipybot.com. You'll find your credentials in the dashboard under Settings > API.

= How are my products exported? =

The plugin creates a secure REST API endpoint that ZipySearch uses to import your products. This happens automatically when you save your settings and then periodically according to your import schedule.

= Does it work with variable products? =

Yes! The plugin exports each product variation as a separate search result, including variation-specific images, prices, and attributes.

= Can I customize the search input selector? =

Yes, you can specify a custom CSS selector in the plugin settings. The default is `.search-field` which works with most themes.

= How does conversion tracking work? =

The plugin automatically tracks when a customer completes a purchase after using the search. This data appears in your ZipySearch analytics dashboard.

= Is it compatible with my theme? =

ZipySearch works with any WooCommerce-compatible theme. The search widget is injected dynamically and styled to match your site.

= Is it compatible with HPOS (High-Performance Order Storage)? =

Yes! ZipySearch is fully compatible with WooCommerce HPOS. The plugin declares HPOS compatibility and works seamlessly with both legacy and HPOS order storage.

= Does it work with WooCommerce Blocks? =

Yes! ZipySearch is compatible with WooCommerce Cart and Checkout blocks as well as classic shortcode-based checkout.

= How do I completely remove all plugin data? =

By default, plugin settings are preserved when you uninstall to make reinstallation easier. To remove all data, add this line to your wp-config.php before uninstalling:
`define( 'ZIPYSEARCH_REMOVE_ALL_DATA', true );`

== Screenshots ==

1. Plugin settings page
2. Search autocomplete in action
3. Analytics dashboard

== Changelog ==

= 1.0.1 =
* Added - SKU (reference) and barcode (GTIN/UPC/EAN/ISBN) columns to the product export, matching the PrestaShop module

= 1.0.0 =
* Initial release
* Product export via REST API
* Search widget injection
* Conversion tracking
* Variable products support
* Admin settings page
* HPOS compatibility
* Block editor compatibility

== Upgrade Notice ==

= 1.0.1 =
Adds SKU and barcode (GTIN) to the product export. Re-import your products to index the new fields.

= 1.0.0 =
Initial release of ZipySearch for WooCommerce.
