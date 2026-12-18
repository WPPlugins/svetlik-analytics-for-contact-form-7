<?php

if ( ! defined( 'ABSPATH' ) ) exit;

class Svetlik_CF7A_Admin_Page {

    private $service;
    private $page_hook;

    public function __construct() {
        $this->service = new Svetlik_CF7A_Analytics_Service();

        add_action( 'admin_menu', [ $this, 'register_menu' ], 20 );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
    }

    public function register_menu() {
        $this->page_hook = add_submenu_page(
            'wpcf7',
            esc_html__( 'CF7 Analytics', 'svetlik-analytics-for-contact-form-7' ),
            esc_html__( 'Analytics', 'svetlik-analytics-for-contact-form-7' ),
            'manage_options',
            'svetlik-analytics-for-contact-form-7',
            [ $this, 'render' ]
        );
    }

    public function enqueue_assets( $hook ) {
        if ( $hook !== $this->page_hook ) {
            return;
        }

        Svetlik_CF7A_Admin_Assets::enqueue();

        wp_localize_script(
            'svetlik-cf7a-admin',
            'svetlikCf7aChartData',
            $this->service->get_chart_data()
        );
    }

    public function render() {

        // Verify nonce for admin filters (GET form)
        if ( isset( $_GET['svetlik_cf7a_nonce'] ) ) {
            if ( ! wp_verify_nonce(
                sanitize_text_field( wp_unslash( $_GET['svetlik_cf7a_nonce'] ) ),
                'svetlik_cf7a_admin_filters'
            ) ) {
                wp_die( esc_html__( 'Invalid request.', 'svetlik-analytics-for-contact-form-7' ) );
            }
        }

        $context = $this->service->get_page_context();

        require SVETLIK_CF7A_PATH . 'includes/views/admin/page.php';
    }

}
