<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Svetlik_CF7A_Activator {

    public static function activate() {
        global $wpdb;

        $table_name = $wpdb->prefix . SVETLIK_CF7A_EVENTS_TABLE;
        $charset    = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            form_id BIGINT UNSIGNED NOT NULL,
            page_url TEXT NOT NULL,
            referrer TEXT NULL,
            ip_hash VARCHAR(64) NULL,
            created_at DATETIME NOT NULL,
            PRIMARY KEY  (id),
            KEY form_id (form_id),
            KEY created_at (created_at)
        ) $charset;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );
    }

    public static function maybe_upgrade() {
        $installed_db_version = (int) get_option( 'svetlik_cf7a_db_version', 0 );

        if ( $installed_db_version >= SVETLIK_CF7A_DB_VERSION ) {
            return;
        }

        self::maybe_migrate_legacy_table();
        self::activate();

        update_option( 'svetlik_cf7a_db_version', SVETLIK_CF7A_DB_VERSION );
    }

    private static function maybe_migrate_legacy_table() {
        global $wpdb;

        $legacy_table = $wpdb->prefix . 'cf7a_events';
        $table_name   = $wpdb->prefix . SVETLIK_CF7A_EVENTS_TABLE;

        $table_exists = $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- One-time internal migration check; caching not needed.
            $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
        );

        if ( $table_exists ) {
            return;
        }

        $legacy_exists = $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- One-time internal migration check; caching not needed.
            $wpdb->prepare( 'SHOW TABLES LIKE %s', $legacy_table ) // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
        );

        if ( ! $legacy_exists ) {
            return;
        }

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter -- Table names are internal (no user input); safe for one-time migration.
        $wpdb->query( "RENAME TABLE `$legacy_table` TO `$table_name`" );
    }
}
