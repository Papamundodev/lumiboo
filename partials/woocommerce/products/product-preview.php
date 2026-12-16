<?php

use Theme_base\Woocommerce;

$product = $args['product'] ?? wc_get_product(get_the_ID());
if (! ($product instanceof \WC_Product)) {
    return;
}
$product_color_class = Woocommerce::productColorClass($product);
$preview_prefix_price = get_field('preview_prefix_price', $product->get_id()) ?? '';
$preview_suffix_price = get_field('preview_suffix_price', $product->get_id()) ?? '';
$preview_print_badge = get_field('preview_print_badge', $product->get_id()) ?? '';
$preview_print_badge_background_color = $preview_print_badge['background_color'] ?? '';
$preview_print_badge_color = $preview_print_badge['color'] ?? '';
$product_preview_hook = get_field('product_preview_hook', $product->get_id()) ?? '';
?>

<div class="<?= esc_attr(trim('product-preview ' . $product_color_class)); ?>  reveal-item">
    <?php if (!empty($product->get_image_id())) : ?>
        <div class="img-container">
            <img src="<?= esc_url(wp_get_attachment_image_url($product->get_image_id(), 'square-large') ?: wp_get_attachment_image_url($product->get_image_id(), 'full')); ?>" alt="<?= esc_attr($product->get_name()); ?>">
        </div>
    <?php endif; ?>
    <?php if (!empty($product->get_name())) : ?>
        <h3 class="section-title"><?= $product->get_name(); ?></h3>
    <?php endif; ?>
    <?php if ($preview_print_badge['title']) : ?>
        <div class="product-badge-container" style="background-color: <?= $preview_print_badge_background_color; ?>">
            <span class="product-badge" style="color: <?= $preview_print_badge_color; ?>;"><?= $preview_print_badge['title']; ?></span>
        </div>
    <?php else: ?>
        <div></div>
    <?php endif; ?>
    <?php if (!empty($product_preview_hook)) : ?>
        <div class="content-wysiwyg">
            <?= wpautop($product_preview_hook); ?>
        </div>
    <?php endif; ?>
    <?php if ($product->get_price_html()) : ?>
        <div class="product-preview-featured-price">
            <div class="product-price-container">
                <?php if ($preview_prefix_price) : ?>
                    <span class="product-price-prefix"><?= $preview_prefix_price; ?></span>
                <?php endif; ?>
                <!-- Price -->
                <span class="product-price"><?= $product->get_price_html(); ?></span>
                <?php if ($preview_suffix_price) : ?>
                    <span class="product-price-suffix"><?= $preview_suffix_price; ?></span>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
    <div class="button-container">
        <div class="button-background-primary">
            <a href="<?= $product->get_permalink(); ?>" class="btn"><?= __('Voir le produit', 'theme_base'); ?></a>
        </div>
    </div>
</div>