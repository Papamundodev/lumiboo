<?php
$section = $args['section_products_table'] ?? [];
?>

<?php if (!empty($section)) : ?>
    <section class="section-products-table" aria-labelledby="section-products-table-title">
        <div class="container">
            <div class="section-header">
                <?php if (!empty($section['title'])) : ?>
                    <h2 id="section-products-table-title" class="section-title"><?= strip_tags($section['title'], '<strong>'); ?></h2>
                <?php endif; ?>
                <?php if (!empty($section['description'])) : ?>
                    <div class="content-wysiwyg">
                        <?= wpautop($section['description']); ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php if (!empty($section['image']['url'])) : ?>
                <div class="section-products-table-image">
                    <img src="<?= esc_url($section['image']['sizes']['section-wide-image'] ?? $section['image']['url']); ?>" alt="<?= esc_attr($section['image']['alt'] ?? ''); ?>" loading="lazy">
                </div>
            <?php endif; ?>
            <?php if (!empty($section['link'])) : ?>
                <div class="button-wrapper">
                    <div class="button-background-primary">
                        <a href="<?= esc_url($section['link']['url']); ?>" class="btn"><?= esc_html($section['link']['title']); ?></a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>