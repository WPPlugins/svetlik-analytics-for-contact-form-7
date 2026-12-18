<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Svetlik_CF7A_Tracker {

    public function __construct() {
        add_action( 'wpcf7_submit', array( $this, 'track_submission' ), 10, 2 );
    }

    /**
     * Track successful CF7 submissions (email-agnostic).
     *
     * @param WPCF7_ContactForm $contact_form
     * @param array            $result
     */
    public function track_submission( $contact_form, $result ) {

        if ( ! $contact_form instanceof WPCF7_ContactForm ) {
            return;
        }

        // Track only real submissions (passed validation)
        if ( ! isset( $result['status'] ) || ! in_array(
            $result['status'],
            array( 'mail_sent', 'mail_failed' ),
            true
        ) ) {
            return;
        }

        $submission = WPCF7_Submission::get_instance();

        if ( ! $submission ) {
            return;
        }

        global $wpdb;

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
        $wpdb->insert(
            $wpdb->prefix . SVETLIK_CF7A_EVENTS_TABLE,
            array(
                'form_id'    => (int) $contact_form->id(),
                'page_url'   => esc_url_raw( $submission->get_meta( 'url' ) ),
                'referrer'   => esc_url_raw( wp_get_referer() ),
                'ip_hash'    => $this->get_ip_hash( $submission ),
                'created_at' => current_time( 'mysql' ),
            ),
            array( '%d', '%s', '%s', '%s', '%s' )
        );
    }

    /**
     * Hash visitor IP (GDPR-friendly).
     *
     * @param WPCF7_Submission $submission
     * @return string|null
     */
    private function get_ip_hash( $submission ) {

        $ip = $submission->get_meta( 'remote_ip' );

        if ( empty( $ip ) ) {
            return null;
        }

        return hash( 'sha256', $ip );
    }
}
