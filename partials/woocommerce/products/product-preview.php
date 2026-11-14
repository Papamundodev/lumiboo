<?php

$product = $args['product'] ?? wc_get_product(get_the_ID());
if (! ($product instanceof \WC_Product)) {
    return;
}
?>

<div class="product-preview">
    <?php if (!empty($product->get_image_id())) : ?>
        <div class="img-container">
            <img src="<?= wp_get_attachment_image_url($product->get_image_id(), 'full'); ?>" alt="<?= esc_attr($product->get_name()); ?>">
        </div>
    <?php endif; ?>
    <?php if (!empty($product->get_name())) : ?>
        <h3 class="section-title"><?= $product->get_name(); ?></h3>
    <?php endif; ?>
    <?php if (!empty($product->get_short_description())) : ?>
        <div class="content-wysiwyg">
            <?= wpautop($product->get_short_description()); ?>
        </div>
    <?php endif; ?>
    <div class="button-container">
        <div class="button-background-primary">
            <a href="<?= $product->get_permalink(); ?>" class="btn"><?= __('Voir le produit', 'theme_base'); ?></a>
        </div>
    </div>
</div>