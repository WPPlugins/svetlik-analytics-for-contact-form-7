<?php

if ( ! defined( 'ABSPATH' ) ) exit;

class Svetlik_CF7A_Analytics_Trends {

    public static function range( $repo, $form_id, $since, $until ) {

        $current = $repo->get_total( $form_id, $since, $until );
        $period  = strtotime( $until ) - strtotime( $since );

        if ( $period <= 0 ) {
            return null;
        }

        $previous = $repo->get_total(
            $form_id,
            wp_date( 'Y-m-d H:i:s', strtotime( $since ) - $period ),
            $since
        );

        if ( $previous === 0 ) {
            return null;
        }

        return round( ( ( $current - $previous ) / $previous ) * 100 );
    }

    public static function range_all( Svetlik_CF7A_Analytics_Repository $repo, $since, $until ) {

        // current period
        $current = $repo->get_total_submissions_all( [
            'since' => $since,
            'until' => $until,
        ] );

        // length in days (inclusive)
        $days = (int) floor(
            ( strtotime( $until ) - strtotime( $since ) ) / DAY_IN_SECONDS
        ) + 1;

        // previous period (same length, WP timezone safe)
        $prev_since = wp_date(
            'Y-m-d H:i:s',
            strtotime( "-{$days} days", strtotime( $since ) )
        );

        $prev_until = wp_date(
            'Y-m-d H:i:s',
            strtotime( '-1 day', strtotime( $since ) )
        );

        $previous = $repo->get_total_submissions_all( [
            'since' => $prev_since,
            'until' => $prev_until,
        ] );

        if ( $previous <= 0 ) {
            return null;
        }

        return round( ( ( $current - $previous ) / $previous ) * 100 );
    }
}
