<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="cf7a-card cf7a-chart-card">

    <div class="cf7a-chart-header">
        <h2><?php esc_html_e( 'Submissions over time', 'svetlik-analytics-for-contact-form-7' ); ?></h2>

        <?php if ( ! empty( $context['range'] ) ) : ?>
            <span class="cf7a-chart-range">
                <?php
                echo esc_html(
                    wp_date( 'M j, Y', strtotime( $context['range']['since'] ) ) .
                    ' – ' .
                    wp_date( 'M j, Y', strtotime( $context['range']['until'] ) )
                );
                ?>
            </span>
        <?php endif; ?>
    </div>

    <?php if ( $context['has_data'] ) : ?>

        <div class="cf7a-chart-wrapper">
            <canvas id="svetlik-cf7a-submissions-chart" height="80"></canvas>
        </div>

    <?php else : ?>

        <div class="cf7a-empty-chart">
            <?php esc_html_e( 'No submissions for the selected period.', 'svetlik-analytics-for-contact-form-7' ); ?>
        </div>

    <?php endif; ?>

</div>
