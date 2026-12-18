<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="cf7a-kpis">

    <div class="cf7a-card cf7a-kpi">

        <div class="cf7a-kpi-title">
            <?php esc_html_e( 'Total submissions', 'svetlik-analytics-for-contact-form-7' ); ?>
        </div>

        <div class="cf7a-kpi-desc">
            <?php esc_html_e( 'All form submissions within the selected date range.', 'svetlik-analytics-for-contact-form-7' ); ?>
        </div>

        <div class="cf7a-kpi-value">
            <?php echo esc_html( $context['total'] ); ?>
        </div>

        <?php if ( null !== $context['trend'] ) : ?>
            <div class="cf7a-kpi-trend <?php echo $context['trend'] >= 0 ? 'cf7a-trend-up' : 'cf7a-trend-down'; ?>">
                <?php echo esc_html( ( $context['trend'] >= 0 ? '▲ ' : '▼ ' ) . abs( $context['trend'] ) . '%' ); ?>
            </div>
        <?php else : ?>
            <div class="cf7a-kpi-trend cf7a-trend-neutral">—</div>
        <?php endif; ?>

    </div>

    <div class="cf7a-card cf7a-kpi">

        <div class="cf7a-kpi-title">
            <?php esc_html_e( 'Last 7 days', 'svetlik-analytics-for-contact-form-7' ); ?>
        </div>

        <div class="cf7a-kpi-desc">
            <?php esc_html_e( 'Number of submissions received in the past 7 days.', 'svetlik-analytics-for-contact-form-7' ); ?>
        </div>

        <div class="cf7a-kpi-value">
            <?php echo esc_html( $context['last_7_days'] ); ?>
        </div>

    </div>

</div>
