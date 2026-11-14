<?php
$section = $args['section_products_table'] ?? [];
?>

<?php if (!empty($section)) : ?>
    <section class="section-products-table" aria-labelledby="section-products-table-title">
        <div class="container">
            <?php if (!empty($section['title'])) : ?>
                <div class="section-header">
                    <h2 id="section-products-table-title" class="section-title"><?= strip_tags($section['title'], '<strong>'); ?></h2>
                </div>
            <?php endif; ?>
            <?php if (!empty($section['image']['url'])) : ?>
                <div class="section-products-table-image">
                    <img src="<?= esc_url($section['image']['url']); ?>" alt="<?= esc_attr($section['image']['alt']); ?>" loading="lazy">
                </div>
            <?php endif; ?>
            <div class="button-wrapper">
                <div class="button-background-primary">
                    <a href="<?= esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="btn"><?= __('Je réserve', 'theme_base'); ?></a>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
