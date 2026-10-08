<?php
/**
 * ZipySearch Uninstall
 *
 * Fired when the plugin is uninstalled.
 *
 * @package ZipySearch
 * @since 1.0.0
 */

// If uninstall not called from WordPress, exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

/**
 * Check if we should remove all data
 *
 * By default, we keep the options to preserve configuration on reinstall.
 * Users can enable complete data removal by adding this to wp-config.php:
 * define( 'ZIPYSEARCH_REMOVE_ALL_DATA', true );
 */
if ( defined( 'ZIPYSEARCH_REMOVE_ALL_DATA' ) && ZIPYSEARCH_REMOVE_ALL_DATA ) {
    // Remove plugin options
    delete_option( 'zipysearch_tenant_slug' );
    delete_option( 'zipysearch_api_key' );
    delete_option( 'zipysearch_export_token' );
    delete_option( 'zipysearch_widget_enabled' );
    delete_option( 'zipysearch_input_selector' );
    delete_option( 'zipysearch_conversion_tracking' );
    delete_option( 'zipysearch_debug_mode' );

    // Remove tracking metadata from orders
    global $wpdb;

    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Cleanup only runs on uninstall
    $wpdb->query(
        $wpdb->prepare(
            "DELETE FROM {$wpdb->postmeta} WHERE meta_key = %s",
            '_zipysearch_tracked'
        )
    );

    // For HPOS compatibility, also clean wc_orders_meta if it exists
    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Cleanup only runs on uninstall
    if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $wpdb->prefix . 'wc_orders_meta' ) ) ) ) {
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Cleanup only runs on uninstall
        $wpdb->query(
            $wpdb->prepare(
                'DELETE FROM %i WHERE meta_key = %s',
                $wpdb->prefix . 'wc_orders_meta',
                '_zipysearch_tracked'
            )
        );
    }
}
