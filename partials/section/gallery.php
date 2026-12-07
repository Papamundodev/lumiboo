<?php
$section = $args['section_gallery'] ?? [];
$items = array_values(array_filter($section['items'] ?? [], fn($item) => !empty($item['image']['url'])));
$deco = file_get_contents(get_template_directory() . '/resources/images/decoX.svg');
?>

<?php if (!empty($items)) : ?>
    <section class="section-product-gallery container" aria-label="<?= esc_attr__('Galerie photos', 'theme_base'); ?>">
        <div class="product-gallery">
            <?php foreach ($items as $item) : ?>
                <div class="img-container-wrapper">
                    <div class="img-container">
                        <img src="<?= esc_url($item['image']['sizes']['event-gallery-image'] ?? $item['image']['url']); ?>" alt="<?= esc_attr($item['image']['alt'] ?? ''); ?>" loading="lazy">
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="section-img animation-moving">
                <div class="flying-img-container-primary"><?= $deco; ?></div>
                <div class="flying-img-container-secondary"><?= $deco; ?></div>
                <div class="flying-img-container-tertiary"><?= $deco; ?></div>
            </div>
        </div>
    </section>
<?php endif; ?>
