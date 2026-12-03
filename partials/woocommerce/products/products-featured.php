<?php

use Theme_base\Base;

$products = $args['products'] ?? [];
$title = $args['title'] ?? __('Nos produits du moment', 'theme_base');
$description = $args['description'] ?? '';
if (! is_array($products) || count($products) === 0) {
    return;
}
?>

<section aria-labelledby="section-products-title" id="section-products-front-page" class="section-products section-products-featured">
    <div class="section-header">
        <?php if ($title) : ?>
            <h2 id="section-products-title" class="section-title"><?= strip_tags($title, '<strong>'); ?></h2>
        <?php endif; ?>
        <?php if ($description) : ?>
            <div class="content-wysiwyg">
                <?= wpautop($description); ?>
            </div>
        <?php endif; ?>
    </div>
    <div class="products-featured-container">
        <?php foreach ($products as $product_post) : ?>
            <?php $p = wc_get_product($product_post->ID); ?>
            <?php if (! ($p instanceof \WC_Product)) {
                continue;
            } ?>
            <?php get_template_part('partials/woocommerce/products/product-preview-featured', null, ['product' => $p]); ?>
        <?php endforeach; ?>
    </div>
    <div class="section-img animation-moving">
        <div class="flying-img-container-primary">
            <?php echo file_get_contents(get_template_directory() . '/resources/images/decoX.svg'); ?>
        </div>
        <div class="flying-img-container-secondary">
            <?php echo file_get_contents(get_template_directory() . '/resources/images/decoX.svg'); ?>
        </div>
        <div class="flying-img-container-tertiary">
            <?php echo file_get_contents(get_template_directory() . '/resources/images/decoX.svg'); ?>
        </div>
    </div>
</section>