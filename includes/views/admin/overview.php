<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="wrap cf7a-wrap">

    <?php if ( $context['has_data'] ) : ?>
        <?php require 'kpis.php'; ?>
    <?php else : ?>
        <?php require 'empty-state.php'; ?>
    <?php endif; ?>

    <?php require 'chart.php'; ?>
    <?php require 'top-forms.php'; ?>
    
    <?php
    if ( apply_filters( 'svetlik_cf7a_show_pro_section', true ) ) {
        require 'pro-section.php';
    }
    ?>

</div>
