<?php
/**
 * ZipySearch Widget class
 *
 * @package ZipySearch
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * ZipySearch Widget class
 */
class ZipySearch_Widget {

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'wp_head', array( $this, 'inject_widget' ), 99 );
    }

    /**
     * Inject widget script in frontend
     */
    public function inject_widget() {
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

        $input_selector = ZipySearch::get_input_selector();
        $debug          = ZipySearch::is_debug_enabled();
        $api_url        = ZIPYSEARCH_API_URL;

        ?>
<script src="<?php echo esc_url( $api_url ); ?>/widget/zipysearch.min.js" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof ZipySearch !== 'undefined') {
        ZipySearch.init({
            inputSelector: <?php echo wp_json_encode( $input_selector ); ?>,
            apiUrl: <?php echo wp_json_encode( $api_url ); ?>,
            tenant: <?php echo wp_json_encode( $tenant ); ?><?php if ( $debug ) : ?>,
            debug: true<?php endif; ?>
        });
    }
});
</script>
        <?php
    }
}
