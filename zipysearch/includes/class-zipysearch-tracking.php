<?php
/**
 * ZipySearch Tracking class
 *
 * @package ZipySearch
 * @since 1.0.0
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * ZipySearch Tracking class
 *
 * Handles conversion tracking on the order confirmation page.
 *
 * @since 1.0.0
 */
class ZipySearch_Tracking {

    /**
     * Constructor
     *
     * @since 1.0.0
     */
    public function __construct() {
        add_action( 'woocommerce_thankyou', array( $this, 'track_conversion' ), 10, 1 );
    }

    /**
     * Track conversion on order confirmation page
     *
     * @since 1.0.0
     * @param int $order_id Order ID.
     * @return void
     */
    public function track_conversion( $order_id ) {
        // Check if conversion tracking is enabled
        if ( ! ZipySearch::is_conversion_tracking_enabled() ) {
            return;
        }

        // Get tenant slug
        $tenant = ZipySearch::get_tenant_slug();
        if ( empty( $tenant ) ) {
            return;
        }

        // Validate order ID
        $order_id = absint( $order_id );
        if ( ! $order_id ) {
            return;
        }

        // Prevent duplicate tracking
        $order = wc_get_order( $order_id );
        if ( ! $order || $order->get_meta( '_zipysearch_tracked' ) ) {
            return;
        }

        // Mark order as tracked
        $order->update_meta_data( '_zipysearch_tracked', 'yes' );
        $order->save();

        $api_url = ZIPYSEARCH_API_URL;

        // Enqueue tracking script
        wp_enqueue_script(
            'zipysearch-tracking',
            ZIPYSEARCH_PLUGIN_URL . 'assets/js/tracking.js',
            array(),
            ZIPYSEARCH_VERSION,
            array(
                'strategy' => 'defer',
                'in_footer' => true,
            )
        );

        // Localize script with tracking data
        wp_localize_script(
            'zipysearch-tracking',
            'zipysearchTracking',
            array(
                'apiUrl'  => $api_url,
                'tenant'  => $tenant,
                'orderId' => $order_id,
            )
        );
    }
}
