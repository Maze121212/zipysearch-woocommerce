<?php
/**
 * Admin page template
 *
 * @package ZipySearch
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="wrap zipysearch-admin">
    <h1>
        <?php esc_html_e( 'ZipySearch Settings', 'zipysearch' ); ?>
    </h1>

    <?php
    // Show notices (read-only flags set by WordPress redirects, no data is processed)
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    if ( isset( $_GET['settings-updated'] ) && 'true' === sanitize_text_field( wp_unslash( $_GET['settings-updated'] ) ) ) :
        ?>
        <div class="notice notice-success is-dismissible">
            <p><?php esc_html_e( 'Settings saved and synchronized with ZipySearch.', 'zipysearch' ); ?></p>
        </div>
    <?php endif; ?>

    <?php
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    if ( isset( $_GET['token-regenerated'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['token-regenerated'] ) ) ) :
        ?>
        <div class="notice notice-success is-dismissible">
            <p><?php esc_html_e( 'Export token regenerated successfully.', 'zipysearch' ); ?></p>
        </div>
    <?php endif; ?>

    <!-- Instructions -->
    <div class="zipysearch-instructions">
        <h2><?php esc_html_e( 'Getting Started', 'zipysearch' ); ?></h2>
        <ol>
            <li>
                <?php
                printf(
                    /* translators: %s: Link to ZipySearch registration */
                    esc_html__( 'Create your free account on %s. A free plan with 10,000 searches/month is included.', 'zipysearch' ),
                    '<a href="https://search.zipybot.com/register" target="_blank" rel="noopener noreferrer">ZipySearch</a>'
                );
                ?>
            </li>
            <li>
                <?php
                printf(
                    /* translators: %s: Link to ZipySearch dashboard */
                    esc_html__( 'Log in to your %s to get your Account ID and API Key.', 'zipysearch' ),
                    '<a href="https://search.zipybot.com" target="_blank" rel="noopener noreferrer">ZipySearch dashboard</a>'
                );
                ?>
            </li>
            <li><?php esc_html_e( 'Enter your credentials in the form below and save.', 'zipysearch' ); ?></li>
            <li><?php esc_html_e( 'The plugin will automatically configure the product export URL and start importing your products.', 'zipysearch' ); ?></li>
            <li><?php esc_html_e( 'The search widget will be automatically added to your store.', 'zipysearch' ); ?></li>
        </ol>
    </div>

    <!-- Settings Form -->
    <form method="post" action="options.php">
        <?php
        settings_fields( 'zipysearch' );
        do_settings_sections( 'zipysearch' );
        submit_button( __( 'Save Settings', 'zipysearch' ) );
        ?>
    </form>

    <!-- Help Section -->
    <div class="zipysearch-help">
        <h2><?php esc_html_e( 'Need Help?', 'zipysearch' ); ?></h2>
        <p>
            <?php
            printf(
                /* translators: %s: Link to documentation */
                esc_html__( 'Check our %s for detailed instructions and troubleshooting.', 'zipysearch' ),
                '<a href="https://github.com/Maze121212/zipysearch-woocommerce#readme" target="_blank" rel="noopener noreferrer">' . esc_html__( 'documentation', 'zipysearch' ) . '</a>'
            );
            ?>
        </p>
        <p>
            <?php
            printf(
                /* translators: %s: Support email */
                esc_html__( 'For support, contact us at %s', 'zipysearch' ),
                '<a href="mailto:support@zipybot.com">support@zipybot.com</a>'
            );
            ?>
        </p>
    </div>
</div>
