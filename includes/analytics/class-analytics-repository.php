<?php
// phpcs:disable PluginCheck.Security.DirectDB.UnescapedDBParameter
// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery
// phpcs:disable WordPress.DB.DirectDatabaseQuery.NoCaching

if ( ! defined( 'ABSPATH' ) ) exit;

class Svetlik_CF7A_Analytics_Repository {

    private $table;

    public function __construct() {
        global $wpdb;
        $this->table = $wpdb->prefix . SVETLIK_CF7A_EVENTS_TABLE;
    }

    public function get_total( $form_id, $since, $until ) {
        global $wpdb;

        $where = [ 'created_at BETWEEN %s AND %s' ];
        $args  = [ $since, $until ];

        if ( $form_id ) {
            $where[] = 'form_id = %d';
            $args[]  = $form_id;
        }

        $sql = "
            SELECT COUNT(*)
            FROM {$this->table}
            WHERE " . implode( ' AND ', $where );

        return (int) $wpdb->get_var(
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
            $wpdb->prepare( $sql, $args )
        );
    }

    public function get_daily( $form_id, $since, $until ) {
        global $wpdb;

        $where = [ 'created_at BETWEEN %s AND %s' ];
        $args  = [ $since, $until ];

        if ( $form_id ) {
            $where[] = 'form_id = %d';
            $args[]  = $form_id;
        }

        $sql = "
            SELECT DATE(created_at) AS day, COUNT(*) AS total
            FROM {$this->table}
            WHERE " . implode( ' AND ', $where ) . "
            GROUP BY DATE(created_at)
            ORDER BY day ASC
        ";

        return $wpdb->get_results(
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
            $wpdb->prepare( $sql, $args ),
            ARRAY_A
        );
    }

    public function get_top_forms( $since, $until, $limit = 5 ) {
        global $wpdb;

        $sql = "
            SELECT form_id, COUNT(*) AS total
            FROM {$this->table}
            WHERE created_at BETWEEN %s AND %s
            GROUP BY form_id
            ORDER BY total DESC
            LIMIT %d
        ";

        return $wpdb->get_results(
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
            $wpdb->prepare( $sql, $since, $until, $limit ),
            ARRAY_A
        );
    }

    public function get_top_pages_by_form(
        $form_id,
        $since,
        $until,
        array $filters = [],
        $limit = 5
    ) {
        global $wpdb;

        $where = [
            'form_id = %d',
            'created_at BETWEEN %s AND %s',
            "page_url <> ''",
        ];

        $args = [ $form_id, $since, $until ];

        if ( ! empty( $filters['page_contains'] ) ) {
            $where[] = 'page_url LIKE %s';
            $args[]  = '%' . $wpdb->esc_like( $filters['page_contains'] ) . '%';
        }

        if ( ! empty( $filters['referrer_contains'] ) ) {
            $where[] = 'referrer LIKE %s';
            $args[]  = '%' . $wpdb->esc_like( $filters['referrer_contains'] ) . '%';
        }

        $args[] = $limit;

        $sql = "
            SELECT page_url, COUNT(*) AS total
            FROM {$this->table}
            WHERE " . implode( ' AND ', $where ) . "
            GROUP BY page_url
            ORDER BY total DESC
            LIMIT %d
        ";

        return $wpdb->get_results(
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
            $wpdb->prepare( $sql, $args ),
            ARRAY_A
        );
    }

    public function get_top_pages_all( array $range, array $filters = [], $limit = 5 ) {
        global $wpdb;

        $sql = "
            SELECT page_url, COUNT(*) AS total
            FROM {$this->table}
            WHERE created_at BETWEEN %s AND %s
        ";

        $params = [ $range['since'], $range['until'] ];

        if ( ! empty( $filters['page_contains'] ) ) {
            $sql     .= " AND page_url LIKE %s";
            $params[] = '%' . $wpdb->esc_like( $filters['page_contains'] ) . '%';
        }

        $sql .= "
            GROUP BY page_url
            ORDER BY total DESC
            LIMIT %d
        ";

        $params[] = (int) $limit;

        return $wpdb->get_results(
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
            $wpdb->prepare( $sql, ...$params ),
            ARRAY_A
        );
    }

    public function get_total_submissions_all( array $range ) {
        global $wpdb;

        $sql = "
            SELECT COUNT(*)
            FROM {$this->table}
            WHERE created_at BETWEEN %s AND %s
        ";

        return (int) $wpdb->get_var(
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
            $wpdb->prepare( $sql, $range['since'], $range['until'] )
        );
    }

    public function get_avg_per_day_all( array $range ) {
        $total = $this->get_total_submissions_all( $range );

        $days = (int) floor(
            ( strtotime( $range['until'] ) - strtotime( $range['since'] ) )
            / DAY_IN_SECONDS
        ) + 1;

        return $days > 0 ? round( $total / $days, 2 ) : null;
    }

    public function get_best_day_all( array $range ) {
        global $wpdb;

        $sql = "
            SELECT DATE(created_at) AS day, COUNT(*) AS total
            FROM {$this->table}
            WHERE created_at BETWEEN %s AND %s
            GROUP BY day
            ORDER BY total DESC
            LIMIT 1
        ";

        return $wpdb->get_row(
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
            $wpdb->prepare( $sql, $range['since'], $range['until'] ),
            ARRAY_A
        );
    }

    public function get_chart_data_all( array $range ) {
        global $wpdb;

        $sql = "
            SELECT DATE(created_at) AS day, COUNT(*) AS total
            FROM {$this->table}
            WHERE created_at BETWEEN %s AND %s
            GROUP BY day
            ORDER BY day ASC
        ";

        $rows = $wpdb->get_results(
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
            $wpdb->prepare( $sql, $range['since'], $range['until'] ),
            ARRAY_A
        );

        return [
            'labels' => array_column( $rows, 'day' ),
            'values' => array_map( 'intval', array_column( $rows, 'total' ) ),
        ];
    }

    public function get_active_days_all( array $range ) {
        global $wpdb;

        $sql = "
            SELECT COUNT(DISTINCT DATE(created_at))
            FROM {$this->table}
            WHERE created_at BETWEEN %s AND %s
        ";

        return (int) $wpdb->get_var(
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
            $wpdb->prepare( $sql, $range['since'], $range['until'] )
        );
    }

    public function get_total_days( array $range ) {
        return (int) floor(
            ( strtotime( $range['until'] ) - strtotime( $range['since'] ) )
            / DAY_IN_SECONDS
        ) + 1;
    }

    public function get_inactive_days_all( array $range ) {
        return max(
            0,
            $this->get_total_days( $range ) - $this->get_active_days_all( $range )
        );
    }

    public function get_active_ratio_all( array $range ) {
        $total  = $this->get_total_days( $range );
        $active = $this->get_active_days_all( $range );

        return $total > 0 ? round( ( $active / $total ) * 100 ) : null;
    }
}

// phpcs:enable PluginCheck.Security.DirectDB.UnescapedDBParameter
// phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery
// phpcs:enable WordPress.DB.DirectDatabaseQuery.NoCaching
