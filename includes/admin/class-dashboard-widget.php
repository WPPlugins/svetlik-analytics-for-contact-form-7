<?php

if ( ! defined( 'ABSPATH' ) ) exit;

class Svetlik_CF7A_Dashboard_Widget {

    public function __construct() {
        add_action( 'wp_dashboard_setup', [ $this, 'register' ] );
    }

    public function register() {
        if ( current_user_can( 'manage_options' ) ) {
            wp_add_dashboard_widget(
                'svetlik_cf7a_dashboard_widget',
                esc_html__( 'CF7 Analytics', 'svetlik-analytics-for-contact-form-7' ),
                [ $this, 'render' ]
            );
        }
    }

    public function render() {
        $repo  = new Svetlik_CF7A_Analytics_Repository();
        $range = Svetlik_CF7A_Date_Helper::get_range( '7' );

        $total = $repo->get_total(
            0,
            $range['since'],
            $range['until']
        );
        ?>
        <p><strong><?php esc_html_e( 'Submissions last 7 days:', 'svetlik-analytics-for-contact-form-7' ); ?></strong> <?php echo esc_html( $total ); ?></p>
        <p><a href="<?php echo esc_url( admin_url( 'admin.php?page=svetlik-analytics-for-contact-form-7' ) ); ?>">
            <?php esc_html_e( 'View full analytics →', 'svetlik-analytics-for-contact-form-7' ); ?>
        </a></p>
        <?php
    }
}
