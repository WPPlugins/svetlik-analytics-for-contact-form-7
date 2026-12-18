<?php

if ( ! defined( 'ABSPATH' ) ) exit;

class Svetlik_CF7A_Admin_Assets {

    public static function enqueue() {

        wp_enqueue_style(
            'svetlik-cf7a-admin',
            SVETLIK_CF7A_URL . 'assets/css/admin.css',
            [],
            SVETLIK_CF7A_VERSION
        );

        wp_enqueue_script(
            'svetlik-cf7a-chartjs',
            SVETLIK_CF7A_URL . 'assets/vendor/chart/chart.min.js',
            [],
            '4.4.0',
            true
        );

        wp_enqueue_script(
            'svetlik-cf7a-admin',
            SVETLIK_CF7A_URL . 'assets/js/admin.js',
            [ 'svetlik-cf7a-chartjs' ],
            SVETLIK_CF7A_VERSION,
            true
        );
    }
}
