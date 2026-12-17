<?php
$theme_template_name = basename(__FILE__, ".php");
$shop_page_id = wc_get_page_id('shop');
$section_products = get_field('section_products', $shop_page_id) ?: [];
$title = $section_products['title'] ?? get_the_title($shop_page_id);
$content = get_post_field('post_content', $shop_page_id);
?>
<main id="main-<?= $theme_template_name ?>" role="main">

    <div class="container">

        <?php woocommerce_breadcrumb(); ?>
        <div class="section-header">
            <h1 id="section-hero-title"><?= strip_tags($title, '<strong>'); ?></h1>

            <?php if ($content) : ?>
                <div class="content-wysiwyg">
                    <?= apply_filters('the_content', $content); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php get_template_part('partials/section/products', null); ?>

    <?php get_template_part('partials/product/reassurance', null, ['section_reassurance' => get_field('section_reassurance', $shop_page_id) ?: []]); ?>

    <?php get_template_part('partials/section/products-table', null, ['section_products_table' => get_field('section_products_table', $shop_page_id) ?: []]); ?>

</main>