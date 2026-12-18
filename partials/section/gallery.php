<?php

use Theme_base\Base;

$section = $args['section_gallery'] ?? [];
$items = array_values(array_filter($section['items'] ?? [], fn($item) => !empty($item['image']['url'])));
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
            <div class="section-img-left animation-moving">
                <div class="flying-img-container-primary"><?= Base::deco_svg(); ?></div>
                <div class="flying-img-container-secondary"><?= Base::deco_svg(); ?></div>
                <div class="flying-img-container-tertiary"><?= Base::deco_svg(); ?></div>
            </div>
        </div>
    </section>
<?php endif; ?>