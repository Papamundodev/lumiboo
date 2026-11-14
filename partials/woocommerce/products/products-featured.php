<?php

use Theme_base\Base;

$products = $args['products'] ?? [];
$title = $args['title'] ?? __('Nos produits du moment', 'theme_base');
$description = $args['description'] ?? '';
if (! is_array($products) || count($products) === 0) {
    return;
}
?>

<section aria-labelledby="section-products-title" id="section-products-front-page" class="section-products section-products-featured container ">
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
        <?php foreach ($products as $post) : ?>
            <?php $p = wc_get_product($post->ID); ?>
            <?php if (! ($p instanceof \WC_Product)) {
                continue;
            } ?>
            <?php get_template_part('partials/woocommerce/products/product-preview-featured', null, ['product' => $p]); ?>
        <?php endforeach; ?>
    </div>
</section>