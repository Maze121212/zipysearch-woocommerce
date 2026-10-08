/**
 * ZipySearch Admin JavaScript
 *
 * @package ZipySearch
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        // Copy export URL to clipboard
        $('#zipysearch-copy-url').on('click', function(e) {
            e.preventDefault();

            var url = $('#zipysearch-export-url').text();
            var $button = $(this);
            var originalText = $button.text();

            // Use modern clipboard API if available
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(function() {
                    showCopySuccess($button, originalText);
                }).catch(function() {
                    fallbackCopy(url, $button, originalText);
                });
            } else {
                fallbackCopy(url, $button, originalText);
            }
        });

        // Fallback copy method for older browsers
        function fallbackCopy(text, $button, originalText) {
            var $temp = $('<textarea>');
            $('body').append($temp);
            $temp.val(text).select();

            try {
                document.execCommand('copy');
                showCopySuccess($button, originalText);
            } catch (err) {
                console.error('Copy failed:', err);
            }

            $temp.remove();
        }

        // Show copy success feedback
        function showCopySuccess($button, originalText) {
            $button.text(zipysearch_admin.copied || 'Copied!');
            setTimeout(function() {
                $button.text(originalText);
            }, 2000);
        }

        // Confirm export token regeneration
        $('#zipysearch-regenerate-token').on('click', function(e) {
            if (!window.confirm(zipysearch_admin.confirmRegenerate)) {
                e.preventDefault();
            }
        });

        // Toggle API key visibility
        $('#zipysearch-toggle-api-key').on('click', function(e) {
            e.preventDefault();

            var $input = $('#zipysearch_api_key');
            var $button = $(this);

            if ($input.attr('type') === 'password') {
                $input.attr('type', 'text');
                $button.text($button.data('hide-text') || 'Hide');
            } else {
                $input.attr('type', 'password');
                $button.text($button.data('show-text') || 'Show');
            }
        });

        // Store original button text
        var $toggleBtn = $('#zipysearch-toggle-api-key');
        $toggleBtn.data('show-text', $toggleBtn.text());
        $toggleBtn.data('hide-text', 'Hide');
    });

})(jQuery);
