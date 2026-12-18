<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="cf7a-card cf7a-top-forms-card">

    <h3><?php esc_html_e( 'Top performing forms', 'svetlik-analytics-for-contact-form-7' ); ?></h3>

    <?php if ( ! empty( $context['top_forms'] ) ) : ?>

        <ul class="cf7a-top-forms-list">
            <?php foreach ( $context['top_forms'] as $svetlik_cf7a_index => $svetlik_cf7a_row ) : ?>
                <li>
                    <span class="cf7a-top-rank">
                        <?php echo esc_html( $svetlik_cf7a_index + 1 ); ?>
                    </span>

                    <span class="cf7a-top-form-name">
                        <?php
                        $svetlik_cf7a_form = WPCF7_ContactForm::get_instance( $svetlik_cf7a_row['form_id'] );
                        echo esc_html(
                            $svetlik_cf7a_form
                                ? $svetlik_cf7a_form->title()
                                : esc_html__( 'Unknown form', 'svetlik-analytics-for-contact-form-7' )
                        );
                        ?>
                    </span>

                    <span class="cf7a-top-form-total">
                        <?php echo esc_html( $svetlik_cf7a_row['total'] ); ?>
                    </span>
                </li>
            <?php endforeach; ?>
        </ul>

        <p class="cf7a-top-forms-hint">
            <?php esc_html_e(
                'See conversion rates, trends and detailed insights per form with Pro.',
                'svetlik-analytics-for-contact-form-7'
            ); ?>
        </p>

    <?php else : ?>

        <p class="cf7a-empty-inline">
            <?php esc_html_e( 'No form submissions found for the selected period.', 'svetlik-analytics-for-contact-form-7' ); ?>
        </p>

    <?php endif; ?>

</div>
