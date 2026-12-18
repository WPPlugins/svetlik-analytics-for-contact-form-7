<?php
/**
 * Plugin Name: Svetlik Analytics for Contact Form 7
 * Plugin URI:  https://cf7analytics.com
 * Description: View analytics and insights for Contact Form 7 submissions directly in your WordPress dashboard.
 * Version:     1.0.3
 * Requires Plugins: contact-form-7
 * Author:      Jaroslav Svetlik
 * Author URI:  https://cf7analytics.com/contact/
 * License:     GPLv2 or later
 * Text Domain: svetlik-analytics-for-contact-form-7
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'SVETLIK_CF7A_VERSION', '1.0.3' );
define( 'SVETLIK_CF7A_DB_VERSION', 1 );
define( 'SVETLIK_CF7A_PATH', plugin_dir_path( __FILE__ ) );
define( 'SVETLIK_CF7A_URL', plugin_dir_url( __FILE__ ) );
define( 'SVETLIK_CF7A_EVENTS_TABLE', 'svetlik_cf7a_events' );

require_once SVETLIK_CF7A_PATH . 'includes/class-activator.php';
require_once SVETLIK_CF7A_PATH . 'includes/class-deactivator.php';
require_once SVETLIK_CF7A_PATH . 'includes/class-plugin.php';

register_activation_hook(
    __FILE__,
    array( 'Svetlik_CF7A_Activator', 'activate' )
);

register_deactivation_hook(
    __FILE__,
    array( 'Svetlik_CF7A_Deactivator', 'deactivate' )
);

function svetlik_cf7a_run_plugin() {
    $plugin = new Svetlik_CF7A_Plugin();
    $plugin->run();
}
svetlik_cf7a_run_plugin();
