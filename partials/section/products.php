<?php
$title = $args['title'] ?? '';
$heading = ($args['heading'] ?? 'h2') === 'h1' ? 'h1' : 'h2';
$description = $args['description'] ?? '';
$empty_message = $args['empty_message'] ?? '';
$products = $args['products'] ?? \Theme_base\Woocommerce::getVisibleProductsQuery()->posts;
$has_products = is_array($products) && count($products) > 0;
?>

<?php if ($has_products || !empty($empty_message)) : ?>
    <section id="section-products" aria-labelledby="section-products-title" class="section-products">
        <div class="container">
            <div class="section-content">
                <?php if (!empty($title)) : ?>
                    <div class="section-header">
                        <<?= $heading; ?> id="section-products-title" class="section-title"><?= strip_tags($title, '<strong>'); ?></<?= $heading; ?>>
                        <?php if (!empty($description)) : ?>
                            <div class="content-wysiwyg">
                                <?= wpautop($description); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ($has_products) : ?>
                    <?php get_template_part('partials/woocommerce/products/products', null, ['products' => $products]); ?>
                <?php else : ?>
                    <div class="products-empty">
                        <div class="content-wysiwyg">
                            <?= wpautop($empty_message); ?>
                        </div>
                        <div class="button-wrapper">
                            <div class="button-background-primary">
                                <a href="<?= esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="btn"><?= __('Voir tous nos photobooths', 'theme_base'); ?></a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
