<?php
$theme_template_name = basename(__FILE__, ".php");
$section_products = get_field('section_products', wc_get_page_id('shop')) ?: [];
?>
<main id="main-<?= $theme_template_name ?>" role="main">

    <?php woocommerce_breadcrumb(); ?>

    <?php get_template_part('partials/section/products', null, [
        'title' => $section_products['title'] ?? get_the_title(wc_get_page_id('shop')),
        'heading' => 'h1',
    ]); ?>
</main>
