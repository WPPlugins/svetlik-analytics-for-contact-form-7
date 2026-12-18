<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$svetlik_cf7a_filters = $context['filters'];
$svetlik_cf7a_tab     = $context['tab'] ?? 'overview';
?>

<div class="cf7a-toolbar">

    <form method="get" class="cf7a-filters">

        <?php wp_nonce_field( 'svetlik_cf7a_admin_filters', 'svetlik_cf7a_nonce' ); ?>

        <input type="hidden" name="tab" value="<?php echo esc_attr( $svetlik_cf7a_tab ); ?>" />
        <input type="hidden" name="page" value="svetlik-analytics-for-contact-form-7" />

        <div class="cf7a-filters-row">

            <div class="cf7a-filter-group">
                <label><?php esc_html_e( 'Form', 'svetlik-analytics-for-contact-form-7' ); ?></label>
                <div class="cf7a-filter-control">
                    <select name="cf7_form">
                        <option value="all"><?php esc_html_e( 'All forms', 'svetlik-analytics-for-contact-form-7' ); ?></option>

                        <?php
                        if ( class_exists( 'WPCF7_ContactForm' ) ) :
                            foreach ( WPCF7_ContactForm::find() as $svetlik_cf7a_form ) :
                        ?>
                            <option value="<?php echo esc_attr( $svetlik_cf7a_form->id() ); ?>"
                                <?php selected( $svetlik_cf7a_filters['form_id'], $svetlik_cf7a_form->id() ); ?>>
                                <?php echo esc_html( $svetlik_cf7a_form->title() ); ?>
                            </option>
                        <?php
                            endforeach;
                        endif;
                        ?>
                    </select>
                </div>
            </div>

            <div class="cf7a-filter-group">
                <label><?php esc_html_e( 'Date range', 'svetlik-analytics-for-contact-form-7' ); ?></label>
                <div class="cf7a-filter-control">
                    <select name="range">
                        <option value="7" <?php selected( $svetlik_cf7a_filters['range'], '7' ); ?>>
                            <?php esc_html_e( 'Last 7 days', 'svetlik-analytics-for-contact-form-7' ); ?>
                        </option>
                        <option value="30" <?php selected( $svetlik_cf7a_filters['range'], '30' ); ?>>
                            <?php esc_html_e( 'Last 30 days', 'svetlik-analytics-for-contact-form-7' ); ?>
                        </option>
                        <option value="custom" <?php selected( $svetlik_cf7a_filters['range'], 'custom' ); ?>>
                            <?php esc_html_e( 'Custom', 'svetlik-analytics-for-contact-form-7' ); ?>
                        </option>
                    </select>
                </div>
            </div>

            <div class="cf7a-filter-group">
                <label><?php esc_html_e( 'From', 'svetlik-analytics-for-contact-form-7' ); ?></label>
                <div class="cf7a-filter-control">
                    <input type="date" name="from" value="<?php echo esc_attr( $svetlik_cf7a_filters['from'] ); ?>" />
                </div>
            </div>

            <div class="cf7a-filter-group">
                <label><?php esc_html_e( 'To', 'svetlik-analytics-for-contact-form-7' ); ?></label>
                <div class="cf7a-filter-control">
                    <input type="date" name="to" value="<?php echo esc_attr( $svetlik_cf7a_filters['to'] ); ?>" />
                </div>
            </div>

            <div class="cf7a-filter-group cf7a-filter-apply">
                <button class="button button-primary">
                    <?php esc_html_e( 'Apply', 'svetlik-analytics-for-contact-form-7' ); ?>
                </button>
            </div>

        </div>

        <?php do_action( 'svetlik_cf7a_after_filters', $svetlik_cf7a_filters ); ?>

    </form>

</div>
