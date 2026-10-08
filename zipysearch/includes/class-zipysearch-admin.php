<?php
/**
 * ZipySearch Admin class
 *
 * @package ZipySearch
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * ZipySearch Admin class
 */
class ZipySearch_Admin {

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
        add_action( 'admin_post_zipysearch_regenerate_token', array( $this, 'regenerate_token' ) );
    }

    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_submenu_page(
            'woocommerce',
            __( 'ZipySearch', 'zipysearch' ),
            __( 'ZipySearch', 'zipysearch' ),
            'manage_woocommerce',
            'zipysearch',
            array( $this, 'render_admin_page' )
        );
    }

    /**
     * Register settings
     */
    public function register_settings() {
        // Account settings section
        add_settings_section(
            'zipysearch_account',
            __( 'ZipySearch Account', 'zipysearch' ),
            array( $this, 'render_account_section' ),
            'zipysearch'
        );

        // Tenant slug
        register_setting( 'zipysearch', 'zipysearch_tenant_slug', array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
        ) );
        add_settings_field(
            'zipysearch_tenant_slug',
            __( 'ZipySearch Account ID', 'zipysearch' ),
            array( $this, 'render_tenant_slug_field' ),
            'zipysearch',
            'zipysearch_account'
        );

        // API key
        register_setting( 'zipysearch', 'zipysearch_api_key', array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
        ) );
        add_settings_field(
            'zipysearch_api_key',
            __( 'API Key', 'zipysearch' ),
            array( $this, 'render_api_key_field' ),
            'zipysearch',
            'zipysearch_account'
        );

        // Export URL (display only)
        add_settings_field(
            'zipysearch_export_url',
            __( 'Products Export URL', 'zipysearch' ),
            array( $this, 'render_export_url_field' ),
            'zipysearch',
            'zipysearch_account'
        );

        // Widget settings section
        add_settings_section(
            'zipysearch_widget',
            __( 'Widget Settings', 'zipysearch' ),
            array( $this, 'render_widget_section' ),
            'zipysearch'
        );

        // Widget enabled
        register_setting( 'zipysearch', 'zipysearch_widget_enabled', array(
            'type'              => 'string',
            'sanitize_callback' => array( $this, 'sanitize_checkbox' ),
        ) );
        add_settings_field(
            'zipysearch_widget_enabled',
            __( 'Enable Widget', 'zipysearch' ),
            array( $this, 'render_widget_enabled_field' ),
            'zipysearch',
            'zipysearch_widget'
        );

        // Input selector
        register_setting( 'zipysearch', 'zipysearch_input_selector', array(
            'type'              => 'string',
            'sanitize_callback' => array( $this, 'sanitize_css_selector' ),
            'default'           => '.search-field',
        ) );
        add_settings_field(
            'zipysearch_input_selector',
            __( 'Search Input CSS Selector', 'zipysearch' ),
            array( $this, 'render_input_selector_field' ),
            'zipysearch',
            'zipysearch_widget'
        );

        // Tracking settings section
        add_settings_section(
            'zipysearch_tracking',
            __( 'Tracking Settings', 'zipysearch' ),
            array( $this, 'render_tracking_section' ),
            'zipysearch'
        );

        // Conversion tracking
        register_setting( 'zipysearch', 'zipysearch_conversion_tracking', array(
            'type'              => 'string',
            'sanitize_callback' => array( $this, 'sanitize_checkbox' ),
        ) );
        add_settings_field(
            'zipysearch_conversion_tracking',
            __( 'Track Conversions', 'zipysearch' ),
            array( $this, 'render_conversion_tracking_field' ),
            'zipysearch',
            'zipysearch_tracking'
        );

        // Advanced settings section
        add_settings_section(
            'zipysearch_advanced',
            __( 'Advanced Settings', 'zipysearch' ),
            array( $this, 'render_advanced_section' ),
            'zipysearch'
        );

        // Debug mode
        register_setting( 'zipysearch', 'zipysearch_debug_mode', array(
            'type'              => 'string',
            'sanitize_callback' => array( $this, 'sanitize_checkbox' ),
        ) );
        add_settings_field(
            'zipysearch_debug_mode',
            __( 'Debug Mode', 'zipysearch' ),
            array( $this, 'render_debug_mode_field' ),
            'zipysearch',
            'zipysearch_advanced'
        );
    }

    /**
     * Sanitize checkbox value
     *
     * @param string $value Value.
     * @return string
     */
    public function sanitize_checkbox( $value ) {
        return 'yes' === $value ? 'yes' : 'no';
    }

    /**
     * Sanitize CSS selector
     *
     * Validates and sanitizes a CSS selector to prevent XSS attacks.
     *
     * @since 1.0.0
     * @param string $selector CSS selector.
     * @return string Sanitized selector or default value.
     */
    public function sanitize_css_selector( $selector ) {
        $selector = sanitize_text_field( $selector );

        // Allow only safe CSS selector characters
        // Valid: alphanumeric, hyphen, underscore, dot, hash, space, brackets, colon, comma
        if ( preg_match( '/^[a-zA-Z0-9\s\.\#\-\_\[\]\=\"\'\:\,\>\+\~\*]+$/', $selector ) ) {
            return $selector;
        }

        // Return default if invalid
        return '.search-field';
    }

    /**
     * Enqueue admin assets
     *
     * @param string $hook Page hook.
     */
    public function enqueue_admin_assets( $hook ) {
        if ( 'woocommerce_page_zipysearch' !== $hook ) {
            return;
        }

        wp_enqueue_style(
            'zipysearch-admin',
            ZIPYSEARCH_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            ZIPYSEARCH_VERSION
        );

        wp_enqueue_script(
            'zipysearch-admin',
            ZIPYSEARCH_PLUGIN_URL . 'assets/js/admin.js',
            array( 'jquery' ),
            ZIPYSEARCH_VERSION,
            true
        );

        wp_localize_script( 'zipysearch-admin', 'zipysearch_admin', array(
            'copied'            => __( 'Copied!', 'zipysearch' ),
            'confirmRegenerate' => __( 'Are you sure you want to regenerate the export token? The old URL will no longer work.', 'zipysearch' ),
        ) );
    }

    /**
     * Render admin page
     */
    public function render_admin_page() {
        // Check user permissions
        if ( ! current_user_can( 'manage_woocommerce' ) ) {
            return;
        }

        // Show success message after save
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Nonce verified by settings API
        if ( isset( $_GET['settings-updated'] ) && 'true' === sanitize_text_field( wp_unslash( $_GET['settings-updated'] ) ) ) {
            // Sync with ZipySearch API
            $this->sync_with_zipysearch();
        }

        // Include template
        include ZIPYSEARCH_PLUGIN_DIR . 'templates/admin-page.php';
    }

    /**
     * Render account section
     */
    public function render_account_section() {
        echo '<p>' . esc_html__( 'Enter your ZipySearch account credentials. You can find these in your ZipySearch dashboard.', 'zipysearch' ) . '</p>';
    }

    /**
     * Render widget section
     */
    public function render_widget_section() {
        echo '<p>' . esc_html__( 'Configure how the search widget appears on your store.', 'zipysearch' ) . '</p>';
    }

    /**
     * Render tracking section
     */
    public function render_tracking_section() {
        echo '<p>' . esc_html__( 'Configure conversion tracking to measure search performance.', 'zipysearch' ) . '</p>';
    }

    /**
     * Render advanced section
     */
    public function render_advanced_section() {
        echo '<p>' . esc_html__( 'Advanced settings for developers and troubleshooting.', 'zipysearch' ) . '</p>';
    }

    /**
     * Render tenant slug field
     */
    public function render_tenant_slug_field() {
        $value = get_option( 'zipysearch_tenant_slug', '' );
        ?>
        <input type="text"
               name="zipysearch_tenant_slug"
               id="zipysearch_tenant_slug"
               value="<?php echo esc_attr( $value ); ?>"
               class="regular-text"
               placeholder="my-store" />
        <p class="description">
            <?php esc_html_e( 'Your unique account identifier (e.g., my-store)', 'zipysearch' ); ?>
        </p>
        <?php
    }

    /**
     * Render API key field
     */
    public function render_api_key_field() {
        $value = get_option( 'zipysearch_api_key', '' );
        $masked = ! empty( $value ) ? str_repeat( '*', min( strlen( $value ), 32 ) ) . substr( $value, -4 ) : '';
        ?>
        <input type="password"
               name="zipysearch_api_key"
               id="zipysearch_api_key"
               value="<?php echo esc_attr( $value ); ?>"
               class="regular-text"
               autocomplete="new-password" />
        <button type="button" class="button button-secondary" id="zipysearch-toggle-api-key">
            <?php esc_html_e( 'Show', 'zipysearch' ); ?>
        </button>
        <p class="description">
            <?php esc_html_e( 'Enables automatic configuration of the products export URL.', 'zipysearch' ); ?>
        </p>
        <?php
    }

    /**
     * Render export URL field
     */
    public function render_export_url_field() {
        $export_url = ZipySearch::get_export_url();
        ?>
        <div class="zipysearch-export-url-wrapper">
            <code id="zipysearch-export-url"><?php echo esc_url( $export_url ); ?></code>
            <button type="button" class="button button-secondary" id="zipysearch-copy-url">
                <?php esc_html_e( 'Copy', 'zipysearch' ); ?>
            </button>
        </div>
        <p class="description">
            <?php esc_html_e( 'This URL is used to export your products to ZipySearch. It is automatically configured when you save your settings.', 'zipysearch' ); ?>
        </p>
        <p style="margin-top: 10px;">
            <a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=zipysearch_regenerate_token' ), 'zipysearch_regenerate_token', '_wpnonce' ) ); ?>"
               class="button button-secondary"
               id="zipysearch-regenerate-token">
                <?php esc_html_e( 'Regenerate Token', 'zipysearch' ); ?>
            </a>
        </p>
        <?php
    }

    /**
     * Render widget enabled field
     */
    public function render_widget_enabled_field() {
        $value = get_option( 'zipysearch_widget_enabled', 'yes' );
        ?>
        <label for="zipysearch_widget_enabled">
            <input type="checkbox"
                   name="zipysearch_widget_enabled"
                   id="zipysearch_widget_enabled"
                   value="yes"
                   <?php checked( 'yes', $value ); ?> />
            <?php esc_html_e( 'Inject ZipySearch widget on frontend', 'zipysearch' ); ?>
        </label>
        <?php
    }

    /**
     * Render input selector field
     */
    public function render_input_selector_field() {
        $value = get_option( 'zipysearch_input_selector', '.search-field' );
        ?>
        <input type="text"
               name="zipysearch_input_selector"
               id="zipysearch_input_selector"
               value="<?php echo esc_attr( $value ); ?>"
               class="regular-text"
               placeholder=".search-field" />
        <p class="description">
            <?php esc_html_e( 'CSS selector for the search input field. Default: .search-field', 'zipysearch' ); ?>
        </p>
        <?php
    }

    /**
     * Render conversion tracking field
     */
    public function render_conversion_tracking_field() {
        $value = get_option( 'zipysearch_conversion_tracking', 'yes' );
        ?>
        <label for="zipysearch_conversion_tracking">
            <input type="checkbox"
                   name="zipysearch_conversion_tracking"
                   id="zipysearch_conversion_tracking"
                   value="yes"
                   <?php checked( 'yes', $value ); ?> />
            <?php esc_html_e( 'Track conversions on order confirmation page', 'zipysearch' ); ?>
        </label>
        <?php
    }

    /**
     * Render debug mode field
     */
    public function render_debug_mode_field() {
        $value = get_option( 'zipysearch_debug_mode', 'no' );
        ?>
        <label for="zipysearch_debug_mode">
            <input type="checkbox"
                   name="zipysearch_debug_mode"
                   id="zipysearch_debug_mode"
                   value="yes"
                   <?php checked( 'yes', $value ); ?> />
            <?php esc_html_e( 'Enable debug mode (logs to browser console)', 'zipysearch' ); ?>
        </label>
        <?php
    }

    /**
     * Regenerate export token
     */
    public function regenerate_token() {
        // Check nonce
        if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'zipysearch_regenerate_token' ) ) {
            wp_die( esc_html__( 'Security check failed. Please try again.', 'zipysearch' ) );
        }

        // Check permissions
        if ( ! current_user_can( 'manage_woocommerce' ) ) {
            wp_die( esc_html__( 'You do not have permission to perform this action.', 'zipysearch' ) );
        }

        // Generate new token
        update_option( 'zipysearch_export_token', wp_generate_password( 64, false ) );

        // Sync with ZipySearch API
        $this->sync_with_zipysearch();

        // Redirect back
        wp_safe_redirect( admin_url( 'admin.php?page=zipysearch&token-regenerated=1' ) );
        exit;
    }

    /**
     * Sync configuration with ZipySearch API
     *
     * @return array
     */
    public function sync_with_zipysearch() {
        $tenant_slug = get_option( 'zipysearch_tenant_slug', '' );
        $api_key     = get_option( 'zipysearch_api_key', '' );

        if ( empty( $tenant_slug ) || empty( $api_key ) ) {
            return array(
                'success' => false,
                'error'   => __( 'Tenant slug and API key are required.', 'zipysearch' ),
            );
        }

        $export_url     = ZipySearch::get_export_url();
        $shop_domain    = wp_parse_url( home_url(), PHP_URL_HOST );
        $input_selector = get_option( 'zipysearch_input_selector', '.search-field' );

        $data = array(
            'slug'           => $tenant_slug,
            'apiKey'         => $api_key,
            'csvUrl'         => $export_url,
            'csvDelimiter'   => ';',
            'allowedOrigins' => array( $shop_domain ),
            'inputSelector'  => $input_selector,
            'cronEnabled'    => true,
            'cronFrequency'  => 'daily',
            'cronTime'       => '03:00',
            'triggerImport'  => true,
        );

        $response = wp_remote_post(
            ZIPYSEARCH_ADMIN_URL . '/api/module/configure',
            array(
                'headers'     => array(
                    'Content-Type' => 'application/json',
                    'Accept'       => 'application/json',
                ),
                'body'        => wp_json_encode( $data ),
                'timeout'     => 15,
                'redirection' => 3,
            )
        );

        if ( is_wp_error( $response ) ) {
            return array(
                'success' => false,
                'error'   => $response->get_error_message(),
            );
        }

        $code = wp_remote_retrieve_response_code( $response );
        if ( 200 !== $code ) {
            $body = json_decode( wp_remote_retrieve_body( $response ), true );
            return array(
                'success' => false,
                'error'   => isset( $body['error'] ) ? $body['error'] : sprintf( 'HTTP error %d', $code ),
            );
        }

        return array( 'success' => true );
    }
}
