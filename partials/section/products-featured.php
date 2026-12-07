<?php
$section_products = $args['section_products'] ?? [];

?>

<?php if (!empty($section_products)) : ?>
    <?php get_template_part('partials/woocommerce/products/products-featured', null, [
        'products' => !empty($section_products['products'])
            ? $section_products['products']
            : \Theme_base\Woocommerce::getVisibleProductsQuery()->posts,
        'title'       => $section_products['title'] ?? '',
        'description' => $section_products['text'] ?? '',
    ]); ?>
<?php endif; ?>
