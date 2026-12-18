<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$svetlik_cf7a_active_tab = $context['tab'] ?? 'overview';

/**
 * Register admin tabs
 */
$tabs = apply_filters( 'svetlik_cf7a_admin_tabs', [
    'overview' => [
        'label'  => esc_html__( 'Overview', 'svetlik-analytics-for-contact-form-7' ),
        'render' => function ( $context ) {
            require SVETLIK_CF7A_PATH . 'includes/views/admin/overview.php';
        },
    ],
] );

?>

<div class="wrap cf7a-wrap">

    <div class="cf7a-header">
        <div class="cf7a-header-text">
            <h1 class="cf7a-title"><?php esc_html_e( 'CF7 Analytics', 'svetlik-analytics-for-contact-form-7' ); ?></h1>
            <p class="cf7a-subtitle">
                <?php esc_html_e(
                    'Analytics and insights for Contact Form 7 submissions',
                    'svetlik-analytics-for-contact-form-7'
                ); ?>
            </p>
        </div>
    </div>

    <!-- Tabs navigation -->
    <h2 class="nav-tab-wrapper cf7a-tabs">
        <?php foreach ( $tabs as $svetlik_cf7a_tab_id => $tab ) : ?>
            <a
                href="<?php echo esc_url( add_query_arg( 'tab', $svetlik_cf7a_tab_id ) ); ?>"
                class="nav-tab <?php echo $svetlik_cf7a_active_tab === $svetlik_cf7a_tab_id ? 'nav-tab-active' : ''; ?>"
            >
                <?php echo esc_html( $tab['label'] ); ?>
            </a>
        <?php endforeach; ?>
    </h2>

    <?php
    /**
     * Global filters (apply to all tabs)
     */
    if ( $svetlik_cf7a_active_tab !== 'license' ) {
        require SVETLIK_CF7A_PATH . 'includes/views/admin/filters.php';
    }
    ?>

    <!-- Active tab content -->
    <div class="cf7a-tab-content">
        <?php
        if ( isset( $tabs[ $svetlik_cf7a_active_tab ] ) && is_callable( $tabs[ $svetlik_cf7a_active_tab ]['render'] ) ) {
            call_user_func( $tabs[ $svetlik_cf7a_active_tab ]['render'], $context );
        } else {
            // Fallback to overview if tab is invalid
            call_user_func( $tabs['overview']['render'], $context );
        }
        ?>
    </div>

</div>
