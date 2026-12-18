<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="cf7a-card cf7a-empty">
    <h3><?php esc_html_e( 'No data yet', 'svetlik-analytics-for-contact-form-7' ); ?></h3>

    <p>
        <?php esc_html_e(
            'We haven’t received any Contact Form 7 submissions for the selected period yet.',
            'svetlik-analytics-for-contact-form-7'
        ); ?>
    </p>

    <p class="cf7a-empty-hint">
        <?php esc_html_e(
            'Once someone submits a form, analytics will appear here automatically.',
            'svetlik-analytics-for-contact-form-7'
        ); ?>
    </p>
</div>
