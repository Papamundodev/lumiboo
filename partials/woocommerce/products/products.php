<?php

$products = $args['products'] ?? [];
if (! is_array($products) || count($products) === 0) {
    return;
}
?>

<div class="products-grid">
    <?php foreach ($products as $post) : ?>
        <?php $p = wc_get_product($post->ID); ?>
        <?php if (! ($p instanceof \WC_Product)) {
            continue;
        } ?>
        <?php get_template_part('partials/woocommerce/products/product-preview', null, ['product' => $p]); ?>
    <?php endforeach; ?>
</div>
