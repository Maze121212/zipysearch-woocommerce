<?php
/**
 * ZipySearch Tracking class
 *
 * @package ZipySearch
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * ZipySearch Tracking class
 */
class ZipySearch_Tracking {

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'woocommerce_thankyou', array( $this, 'track_conversion' ), 10, 1 );
    }

    /**
     * Track conversion on order confirmation page
     *
     * @param int $order_id Order ID.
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

        $api_url = ZIPYSEARCH_API_URL;

        ?>
<script>
(function() {
    if (typeof ZipySearch !== 'undefined' && ZipySearch.trackConversion) {
        ZipySearch.trackConversion();
    } else {
        var img = new Image();
        img.src = <?php echo wp_json_encode( $api_url ); ?> + '/api.php?action=log-conversion' +
                  '&tenant=' + encodeURIComponent(<?php echo wp_json_encode( $tenant ); ?>) +
                  '&url=' + encodeURIComponent(window.location.href) +
                  '&pixel=1';
    }
})();
</script>
        <?php
    }
}
