<?php

use Theme_base\Base;

$section = $args['section_accordion'] ?? [];
$down_chevron = get_field('down_chevron', 'option');
$chevron = Base::inline_svg_from_attachment($down_chevron) ?: Base::inline_svg('down-chevron.svg');
?>

<?php if (!empty($section['items'])) : ?>
    <section class="section-product-accordion section-faq" aria-label="<?= esc_attr__('Détails du photobooth', 'theme_base'); ?>">
        <div class="container">
            <?php if (!empty($section['title']) || !empty($section['text'])) : ?>
                <div class="section-header">
                    <?php if (!empty($section['title'])) : ?>
                        <h2 class="section-title"><?= strip_tags($section['title']); ?></h2>
                    <?php endif; ?>
                    <?php if (!empty($section['text'])) : ?>
                        <div class="content-wysiwyg">
                            <?= wpautop($section['text']); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <div class="product-accordion">
                <?php foreach ($section['items'] as $index => $item) : ?>
                    <details class="product-accordion-item dropdown-details reveal-item" name="product-accordion" <?= $index === 0 ? 'open' : ''; ?>>
                        <summary>
                            <span class="product-accordion-title dropdown-title"><?= esc_html($item['title']); ?></span>
                            <div class="plusminus-button"></div>
                        </summary>
                        <div class="product-accordion-content<?= !empty($item['image']['url']) ? ' has-image' : ''; ?>">
                            <?php if (!empty($item['image']['url'])) : ?>
                                <div class="img-container">
                                    <img src="<?= esc_url($item['image']['sizes']['medium_large'] ?? $item['image']['url']); ?>" alt="<?= esc_attr($item['image']['alt'] ?? ''); ?>" loading="lazy">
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
        <?php if (is_product()) : ?>
            <div class="section-img animation-moving">
                <div class="flying-img-container-primary"><?= Base::deco_svg(); ?></div>
                <div class="flying-img-container-secondary"><?= Base::deco_svg(); ?></div>
                <div class="flying-img-container-tertiary"><?= Base::deco_svg(); ?></div>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>