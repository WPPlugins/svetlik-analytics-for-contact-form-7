<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Svetlik_CF7A_Dependency_Check {

    public static function init() {
        add_action( 'admin_notices', array( __CLASS__, 'missing_cf7_notice' ) );
    }

    public static function missing_cf7_notice() {

        if ( defined( 'WPCF7_VERSION' ) ) {
            return;
        }

        if ( ! current_user_can( 'activate_plugins' ) ) {
            return;
        }

        $install_url = wp_nonce_url(
            self_admin_url( 'update.php?action=install-plugin&plugin=contact-form-7' ),
            'install-plugin_contact-form-7'
        );

        ?>
        <div class="notice notice-warning">
            <p>
                <strong><?php esc_html_e( 'Svetlik Analytics:', 'svetlik-analytics-for-contact-form-7' ); ?></strong>
                <?php esc_html_e( 'Contact Form 7 is not installed or activated.', 'svetlik-analytics-for-contact-form-7' ); ?>
                <a href="<?php echo esc_url( $install_url ); ?>">
                    <?php esc_html_e( 'Install Contact Form 7', 'svetlik-analytics-for-contact-form-7' ); ?>
                </a>
            </p>
        </div>
        <?php
    }
}
