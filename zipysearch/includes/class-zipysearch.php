<?php
/**
 * ZipySearch main class
 *
 * @package ZipySearch
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * ZipySearch main class
 */
class ZipySearch {

    /**
     * Single instance of the class
     *
     * @var ZipySearch
     */
    private static $instance = null;

    /**
     * Admin instance
     *
     * @var ZipySearch_Admin
     */
    public $admin;

    /**
     * Exporter instance
     *
     * @var ZipySearch_Exporter
     */
    public $exporter;

    /**
     * Widget instance
     *
     * @var ZipySearch_Widget
     */
    public $widget;

    /**
     * Tracking instance
     *
     * @var ZipySearch_Tracking
     */
    public $tracking;

    /**
     * Main ZipySearch Instance
     *
     * @return ZipySearch
     */
    public static function instance() {
        if ( is_null( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        $this->init_hooks();
        $this->init_modules();
    }

    /**
     * Initialize hooks
     */
    private function init_hooks() {
        // Register REST API endpoint
        add_action( 'rest_api_init', array( $this, 'register_rest_routes' ) );
    }

    /**
     * Initialize modules
     */
    private function init_modules() {
        $this->admin    = new ZipySearch_Admin();
        $this->exporter = new ZipySearch_Exporter();
        $this->widget   = new ZipySearch_Widget();
        $this->tracking = new ZipySearch_Tracking();
    }

    /**
     * Register REST API routes
     */
    public function register_rest_routes() {
        register_rest_route(
            'zipysearch/v1',
            '/export',
            array(
                'methods'             => 'GET',
                'callback'            => array( $this->exporter, 'handle_export_request' ),
                'permission_callback' => array( $this, 'validate_export_token' ),
            )
        );
    }

    /**
     * Validate export token for REST API
     *
     * @param WP_REST_Request $request Request object.
     * @return bool
     */
    public function validate_export_token( $request ) {
        $token       = $request->get_param( 'token' );
        $valid_token = get_option( 'zipysearch_export_token' );

        if ( empty( $token ) || empty( $valid_token ) || ! is_string( $token ) || ! hash_equals( $valid_token, $token ) ) {
            return new WP_Error(
                'rest_forbidden',
                __( 'Invalid token.', 'zipysearch' ),
                array( 'status' => 403 )
            );
        }

        return true;
    }

    /**
     * Get option value with default
     *
     * @param string $key Option key.
     * @param mixed  $default Default value.
     * @return mixed
     */
    public static function get_option( $key, $default = '' ) {
        return get_option( 'zipysearch_' . $key, $default );
    }

    /**
     * Update option
     *
     * @param string $key Option key.
     * @param mixed  $value Option value.
     * @return bool
     */
    public static function update_option( $key, $value ) {
        return update_option( 'zipysearch_' . $key, $value );
    }

    /**
     * Get export URL
     *
     * @return string
     */
    public static function get_export_url() {
        $token = get_option( 'zipysearch_export_token' );
        return add_query_arg(
            array( 'token' => $token ),
            rest_url( 'zipysearch/v1/export' )
        );
    }

    /**
     * Check if widget is enabled
     *
     * @return bool
     */
    public static function is_widget_enabled() {
        return 'yes' === self::get_option( 'widget_enabled', 'yes' );
    }

    /**
     * Check if conversion tracking is enabled
     *
     * @return bool
     */
    public static function is_conversion_tracking_enabled() {
        return 'yes' === self::get_option( 'conversion_tracking', 'yes' );
    }

    /**
     * Check if debug mode is enabled
     *
     * @return bool
     */
    public static function is_debug_enabled() {
        return 'yes' === self::get_option( 'debug_mode', 'no' );
    }

    /**
     * Get tenant slug
     *
     * @return string
     */
    public static function get_tenant_slug() {
        return self::get_option( 'tenant_slug', '' );
    }

    /**
     * Get API key
     *
     * @return string
     */
    public static function get_api_key() {
        return self::get_option( 'api_key', '' );
    }

    /**
     * Get input selector
     *
     * @return string
     */
    public static function get_input_selector() {
        return self::get_option( 'input_selector', '.search-field' );
    }
}
