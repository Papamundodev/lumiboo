<?php
/**
 * Les chiffres (répéteur `section_chiffres`) sont rendus par le mu-plugin `odometer`.
 */
?>

<?php if (class_exists('\OdometerPlugin\Odometer') && \OdometerPlugin\Odometer::shouldRender()) : ?>
    <section class="section-chiffre" aria-label="<?= esc_attr__('Chiffres clés', 'theme_base'); ?>">
        <div class="container">
            <div class="chiffres-wrapper">
                <?php do_action('theme_odometer_render'); ?>
            </div>
        </div>
    </section>
<?php endif; ?>
