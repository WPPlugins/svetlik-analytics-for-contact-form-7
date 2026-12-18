<?php

if ( ! defined( 'ABSPATH' ) ) exit;

class Svetlik_CF7A_Analytics_Service {

    private $repo;

    public function __construct() {
        $this->repo = new Svetlik_CF7A_Analytics_Repository();
    }

    /**
     * Read, verify (already done in controller), and sanitize request filters.
     */
    protected function get_request_filters() { 

        // Form ID
        if ( isset( $_GET['cf7_form'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            $raw_form = wp_unslash( $_GET['cf7_form'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

            if ( $raw_form === 'all' ) {
                $form_id = 'all';
            } else {
                $form_id = absint( $raw_form );
            }
        } else {
            $form_id = null;
        }

        // Range
        $range = isset( $_GET['range'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            ? sanitize_key( wp_unslash( $_GET['range'] ) ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            : '7';

        // Custom dates
        $from = isset( $_GET['from'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            ? sanitize_text_field( wp_unslash( $_GET['from'] ) ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            : '';

        $to = isset( $_GET['to'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            ? sanitize_text_field( wp_unslash( $_GET['to'] ) ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            : '';

        return Svetlik_CF7A_Date_Helper::normalize_filters(
            $form_id,
            $range,
            $from,
            $to
        );
    }

    public function get_page_context() {

        $filters = $this->get_request_filters();

        $range = Svetlik_CF7A_Date_Helper::get_range(
            $filters['range'],
            $filters['from'],
            $filters['to']
        );

        return [
            'filters'     => $filters,
            'range'       => $range,
            'total'       => $this->repo->get_total(
                $filters['form_id'],
                $range['since'],
                $range['until']
            ),
            'last_7_days' => $this->repo->get_total(
                $filters['form_id'],
                ...Svetlik_CF7A_Date_Helper::get_range( '7' )
            ),
            'trend'       => Svetlik_CF7A_Analytics_Trends::range(
                $this->repo,
                $filters['form_id'],
                $range['since'],
                $range['until']
            ),
            'top_forms'   => $this->repo->get_top_forms(
                $range['since'],
                $range['until']
            ),
            'has_data'    => $this->repo->get_total(
                $filters['form_id'],
                $range['since'],
                $range['until']
            ) > 0,
        ];
    }

    public function get_chart_data() {

        $filters = $this->get_request_filters();

        $range = Svetlik_CF7A_Date_Helper::get_range(
            $filters['range'],
            $filters['from'],
            $filters['to']
        );

        $rows = $this->repo->get_daily(
            $filters['form_id'],
            $range['since'],
            $range['until']
        );

        $labels = [];
        $values = [];

        foreach ( $rows as $row ) {
            $labels[] = $row['day'];
            $values[] = (int) $row['total'];
        }

        return compact( 'labels', 'values' );
    }
}
