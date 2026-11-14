<?php

use Theme_base\Base;

$section = $args['section_accordion'] ?? [];
$down_chevron = get_field('down_chevron', 'option');
$chevron = Base::inline_svg_from_attachment($down_chevron) ?: Base::inline_svg('down-chevron.svg');
?>

<?php if (!empty($section['items'])) : ?>
    <section class="section-product-accordion" aria-label="<?= esc_attr__('Détails du photobooth', 'theme_base'); ?>">
        <div class="container">
            <div class="product-accordion">
                <?php foreach ($section['items'] as $index => $item) : ?>
                    <details class="product-accordion-item dropdown-details" name="product-accordion" <?= $index === 0 ? 'open' : ''; ?>>
                        <summary>
                            <span class="product-accordion-title dropdown-title"><?= esc_html($item['title']); ?></span>
                            <span class="svg-container"><?= $chevron; ?></span>
                        </summary>
                        <div class="product-accordion-content<?= !empty($item['image']['url']) ? ' has-image' : ''; ?>">
                            <?php if (!empty($item['image']['url'])) : ?>
                                <div class="img-container">
                                    <img src="<?= esc_url($item['image']['url']); ?>" alt="<?= esc_attr($item['image']['alt']); ?>" loading="lazy">
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($item['wysiwyg'])) : ?>
                                <div class="content-wysiwyg">
                                    <?= wpautop($item['wysiwyg']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </details>
                <?php endforeach; ?>
                <?php if (!empty($section['button']['url'])) : ?>
                    <div class="button-wrapper">
                        <div class="button-background-primary">
                            <a href="<?= esc_url($section['button']['url']); ?>" class="btn" <?= !empty($section['button']['target']) ? 'target="' . esc_attr($section['button']['target']) . '"' : ''; ?>><?= esc_html($section['button']['title']); ?></a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
