<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Svetlik_CF7A_Date_Helper {

    /**
     * Normalize already-sanitized filter values.
     *
     * @param mixed  $form_id
     * @param string $range
     * @param string $from
     * @param string $to
     */
    public static function normalize_filters( $form_id, $range, $from, $to ) {

        if ( $form_id === 'all' ) {
            // keep string for PRO
        } elseif ( $form_id !== null && $form_id !== '' ) {
            $form_id = (int) $form_id;
        } else {
            $form_id = null;
        }

        return [
            'form_id' => $form_id,
            'range'   => $range ?: '7',
            'from'    => $from,
            'to'      => $to,
        ];
    }

    public static function get_range( $range, $from = '', $to = '' ) {

        $now = current_time( 'timestamp' );

        if ( 'custom' === $range && $from && $to ) {
            return [
                'since' => wp_date( 'Y-m-d H:i:s', strtotime( "$from 00:00:00", $now ) ),
                'until' => wp_date( 'Y-m-d H:i:s', strtotime( "$to 23:59:59", $now ) ),
            ];
        }

        $days = ( '30' === $range ) ? 30 : 7;

        return [
            'since' => wp_date( 'Y-m-d H:i:s', strtotime( "-{$days} days", $now ) ),
            'until' => current_time( 'mysql' ),
        ];
    }

    public static function get_range_days_count( array $range ) {
        if ( empty( $range['since'] ) || empty( $range['until'] ) ) {
            return 0;
        }

        $start = strtotime( $range['since'] );
        $end   = strtotime( $range['until'] );

        if ( ! $start || ! $end || $end < $start ) {
            return 0;
        }

        return (int) floor( ( $end - $start ) / DAY_IN_SECONDS ) + 1;
    }
}
