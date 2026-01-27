/**
 * ZipySearch Conversion Tracking
 *
 * @package ZipySearch
 * @since 1.0.0
 */

(function() {
    'use strict';

    if (typeof zipysearchTracking === 'undefined') {
        return;
    }

    var config = zipysearchTracking;

    // Try to use ZipySearch widget tracking if available
    if (typeof ZipySearch !== 'undefined' && typeof ZipySearch.trackConversion === 'function') {
        ZipySearch.trackConversion();
        return;
    }

    // Fallback: Send tracking via pixel
    var img = new Image();
    img.src = config.apiUrl + '/api.php?action=log-conversion' +
              '&tenant=' + encodeURIComponent(config.tenant) +
              '&url=' + encodeURIComponent(window.location.href) +
              '&order_id=' + encodeURIComponent(config.orderId) +
              '&pixel=1';
})();
