<?php
global $wp_query;
$theme_template_name = basename(__FILE__, ".php");
$object = get_queried_object();
?>
<main id="main-<?= $theme_template_name ?>" class="main" role="main">

    <?php woocommerce_breadcrumb(); ?>

    <?php get_template_part('partials/section/products', null, [
        'title' => $object instanceof WP_Term ? $object->name : '',
        'heading' => 'h1',
        'description' => $object instanceof WP_Term ? $object->description : '',
        'products' => $wp_query->posts,
        'empty_message' => __('Aucun photobooth n’est disponible dans cette catégorie pour le moment.', 'theme_base'),
    ]); ?>

    <?php get_template_part('pagination', null, ['id' => 'section-products', 'first_last' => false]); ?>
</main>
