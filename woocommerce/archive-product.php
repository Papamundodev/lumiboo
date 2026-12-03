<?php
get_header('shop');
?>

<?php woocommerce_output_all_notices(); ?>

<?php if (is_shop()) : ?>
    <?php get_template_part('partials/woocommerce/shop', 'shop'); ?>
<?php elseif (is_product_taxonomy()) : ?>
    <?php get_template_part('partials/woocommerce/product-taxonomy'); ?>
<?php endif; ?>



<?php get_footer('shop'); ?>
