<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Svetlik_CF7A_Plugin {

    public function run() {

        require_once SVETLIK_CF7A_PATH . 'includes/class-activator.php';
        require_once SVETLIK_CF7A_PATH . 'includes/class-deactivator.php';

        add_action( 'plugins_loaded', [ $this, 'boot' ] );
    }

    public function boot() {

        require_once SVETLIK_CF7A_PATH . 'includes/class-dependency-check.php';

        // CF7 NOT loaded → show notice and stop
        if ( ! defined( 'WPCF7_VERSION' ) ) {
            Svetlik_CF7A_Dependency_Check::init();
            return;
        }

        // Ensure DB schema is installed/upgraded even after plugin updates.
        Svetlik_CF7A_Activator::maybe_upgrade();

        /**
         * Helpers
         */
        require_once SVETLIK_CF7A_PATH . 'includes/helpers/class-date-helper.php';

        /**
         * Analytics core
         */
        require_once SVETLIK_CF7A_PATH . 'includes/analytics/class-analytics-repository.php';
        require_once SVETLIK_CF7A_PATH . 'includes/analytics/class-analytics-trends.php';
        require_once SVETLIK_CF7A_PATH . 'includes/analytics/class-analytics-service.php';

        /**
         * Tracker
         */
        require_once SVETLIK_CF7A_PATH . 'includes/class-tracker.php';

        /**
         * Admin
         */
        require_once SVETLIK_CF7A_PATH . 'includes/admin/class-admin-assets.php';
        require_once SVETLIK_CF7A_PATH . 'includes/admin/class-dashboard-widget.php';
        require_once SVETLIK_CF7A_PATH . 'includes/admin/class-admin-page.php';

        // Boot runtime
        new Svetlik_CF7A_Tracker();
        new Svetlik_CF7A_Admin_Page();
        new Svetlik_CF7A_Dashboard_Widget();
    }
}
