<?php

use Theme_base\Base;

$section = $args['section_reassurance'] ?? [];
$links = [
    ['link' => $section['left_link'] ?? null, 'icon' => $section['left_icon'] ?? null],
    ['link' => $section['right_link'] ?? null, 'icon' => $section['right_icon'] ?? null],
];
$product_id = get_the_ID();

?>

<?php if (!empty($section['left_link']['url']) || !empty($section['right_link']['url']) || is_active_sidebar('trustindex')) : ?>
    <section class="section-product-reassurance" aria-label="<?= esc_attr__('Réassurance', 'theme_base'); ?>">
        <div class="container">
            <ul class="reassurance-list">
                <?php foreach ($links as $index => $item) : ?>
                    <?php if ($index === 1 && !empty($section['shortcode'])) : ?>
                        <li class="reassurance-rating">
                            <?= do_shortcode($section['shortcode']); ?>
                        </li>
                    <?php endif; ?>
                    <?php if (!empty($item['link']['url'])) : ?>
                        <li>
                            <a href="<?= esc_url($item['link']['url']); ?>" class="button-pill-primary" <?= !empty($item['link']['target']) ? 'target="' . esc_attr($item['link']['target']) . '"' : ''; ?>>
                                <?php if (!empty($item['icon'])) : ?>
                                    <span class="svg-container"><?= Base::inline_svg_from_attachment($item['icon']); ?></span>
                                <?php endif; ?>
                                <?= esc_html($item['link']['title']); ?>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>
<?php endif; ?>