<?php
/**
 * Plugin Name: ZipySearch
 * Plugin URI: https://www.zipybot.com/search
 * Description: Intelligent search engine for WooCommerce. Replace native search with ZipySearch featuring autocomplete, filters and analytics.
 * Version: 1.0.2
 * Author: ZipySearch
 * Author URI: https://zipybot.com
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: zipysearch
 * Domain Path: /languages
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 8.0
 * WC tested up to: 10.4.3
 *
 * @package ZipySearch
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Plugin constants
define( 'ZIPYSEARCH_VERSION', '1.0.2' );
define( 'ZIPYSEARCH_PLUGIN_FILE', __FILE__ );
define( 'ZIPYSEARCH_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'ZIPYSEARCH_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'ZIPYSEARCH_API_URL', 'https://api-search.zipybot.com' );
define( 'ZIPYSEARCH_ADMIN_URL', 'https://search.zipybot.com' );

/**
 * Check if WooCommerce is active
 */
function zipysearch_is_woocommerce_active() {
    return class_exists( 'WooCommerce' );
}

/**
 * Admin notice if WooCommerce is not active
 */
function zipysearch_woocommerce_missing_notice() {
    ?>
    <div class="notice notice-error">
        <p>
            <?php
            printf(
                /* translators: %s: WooCommerce plugin name */
                esc_html__( '%s requires WooCommerce to be installed and active.', 'zipysearch' ),
                '<strong>ZipySearch</strong>'
            );
            ?>
        </p>
    </div>
    <?php
}

/**
 * Initialize the plugin
 */
function zipysearch_init() {
    // Check WooCommerce dependency
    if ( ! zipysearch_is_woocommerce_active() ) {
        add_action( 'admin_notices', 'zipysearch_woocommerce_missing_notice' );
        return;
    }

    // Include required files
    require_once ZIPYSEARCH_PLUGIN_DIR . 'includes/class-zipysearch.php';
    require_once ZIPYSEARCH_PLUGIN_DIR . 'includes/class-zipysearch-admin.php';
    require_once ZIPYSEARCH_PLUGIN_DIR . 'includes/class-zipysearch-exporter.php';
    require_once ZIPYSEARCH_PLUGIN_DIR . 'includes/class-zipysearch-widget.php';
    require_once ZIPYSEARCH_PLUGIN_DIR . 'includes/class-zipysearch-tracking.php';

    // Initialize main class
    ZipySearch::instance();
}
add_action( 'plugins_loaded', 'zipysearch_init' );

/**
 * Activation hook
 */
function zipysearch_activate() {
    // Generate export token if not exists
    if ( ! get_option( 'zipysearch_export_token' ) ) {
        update_option( 'zipysearch_export_token', wp_generate_password( 64, false ) );
    }

    // Set default options
    add_option( 'zipysearch_widget_enabled', 'yes' );
    add_option( 'zipysearch_input_selector', '.search-field' );
    add_option( 'zipysearch_conversion_tracking', 'yes' );
    add_option( 'zipysearch_debug_mode', 'no' );

    // Flush rewrite rules for REST API endpoint
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'zipysearch_activate' );

/**
 * Deactivation hook
 */
function zipysearch_deactivate() {
    // Flush rewrite rules
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'zipysearch_deactivate' );

/**
 * Uninstall hook - Only remove options if user opts in (future feature)
 * For now, we keep the options to preserve configuration on reinstall
 */

/**
 * Add settings link to plugins page
 */
function zipysearch_plugin_action_links( $links ) {
    $settings_link = sprintf(
        '<a href="%s">%s</a>',
        esc_url( admin_url( 'admin.php?page=zipysearch' ) ),
        esc_html__( 'Settings', 'zipysearch' )
    );
    array_unshift( $links, $settings_link );
    return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'zipysearch_plugin_action_links' );

/**
 * Declare HPOS compatibility
 */
add_action( 'before_woocommerce_init', function() {
    if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
    }
} );
