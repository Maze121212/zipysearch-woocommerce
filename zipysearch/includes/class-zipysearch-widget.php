<?php
/**
 * ZipySearch Widget class
 *
 * @package ZipySearch
 * @since 1.0.0
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * ZipySearch Widget class
 *
 * Handles the injection of the ZipySearch widget on the frontend.
 *
 * @since 1.0.0
 */
class ZipySearch_Widget {

    /**
     * Constructor
     *
     * @since 1.0.0
     */
    public function __construct() {
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_widget_scripts' ), 99 );
    }

    /**
     * Enqueue widget scripts on frontend
     *
     * @since 1.0.0
     * @return void
     */
    public function enqueue_widget_scripts() {
        // Check if widget is enabled
        if ( ! ZipySearch::is_widget_enabled() ) {
            return;
        }

        // Get tenant slug
        $tenant = ZipySearch::get_tenant_slug();
        if ( empty( $tenant ) ) {
            return;
        }

        // Don't inject on admin pages
        if ( is_admin() ) {
            return;
        }

        $api_url = ZIPYSEARCH_API_URL;

        // Enqueue the external widget script
        wp_enqueue_script(
            'zipysearch-widget',
            $api_url . '/widget/zipysearch.min.js',
            array(),
            ZIPYSEARCH_VERSION,
            array(
                'strategy' => 'defer',
                'in_footer' => true,
            )
        );

        // Prepare configuration
        $config = array(
            'inputSelector' => ZipySearch::get_input_selector(),
            'apiUrl'        => $api_url,
            'tenant'        => $tenant,
        );

        if ( ZipySearch::is_debug_enabled() ) {
            $config['debug'] = true;
        }

        // Localize script with configuration
        wp_localize_script( 'zipysearch-widget', 'zipysearchConfig', $config );

        // Add inline script to initialize the widget
        wp_add_inline_script(
            'zipysearch-widget',
            'document.addEventListener("DOMContentLoaded", function() {
                if (typeof ZipySearch !== "undefined" && typeof zipysearchConfig !== "undefined") {
                    ZipySearch.init(zipysearchConfig);
                }
            });',
            'after'
        );
    }
}
