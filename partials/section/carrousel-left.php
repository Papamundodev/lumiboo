<?php

use Theme_base\Base;

$section = $args['section_carrousel_left'] ?? [];
$items_field = $section['items'] ?? [];
if ($items_field) {
    $items = array_values(array_filter($items_field ?? [], fn($item) => !empty($item['image']['url'])));
}
$content = $section['content'] ?? [];
$left_arrow = get_field('left_arrow', 'option');
$right_arrow = get_field('right_arrow', 'option');
?>

<?php if (!empty($items_field)) : ?>
    <section class="section-carrousel-left" aria-labelledby="section-carrousel-left-title">
        <div class="container">
            <?php if (!empty($section['title'])) : ?>
                <div class="section-header">
                    <h2 id="section-carrousel-left-title" class="section-title"><?= strip_tags($section['title'], '<strong>'); ?></h2>
                    <?php if (!empty($section['description'])) : ?>
                        <div class="content-wysiwyg">
                            <?= wpautop($section['description']); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <div class="section-carrousel-left-container">
                <?php if (!empty($items)) : ?>
                    <div class="section-carrousel-left-carrousel slider" data-slider-carrousel-left data-count="<?= count($items); ?>">
                        <div class="slider-wrapper carrousel-left-wrapper" data-slider-wrapper-carrousel-left>
                            <?php foreach ($items as $item) : ?>
                                <div class="slide">
                                    <div class="img-container">
                                        <img src="<?= esc_url($item['image']['sizes']['square-large'] ?? $item['image']['url']); ?>" alt="<?= esc_attr($item['image']['alt'] ?? ''); ?>" loading="lazy">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if (count($items) > 1) : ?>
                            <div class="wrapper-button-container">
                                <div class="slide-button-container">
                                    <button class="slide-button-prev slide-button btn" data-slider-prev-carrousel-left aria-label="<?= esc_attr__('Image précédente', 'theme_base'); ?>" title="<?= esc_attr__('Image précédente', 'theme_base'); ?>">
                                        <?= Base::inline_svg_from_attachment($left_arrow) ?: Base::inline_svg('arrow-left.svg'); ?>
                                    </button>
                                </div>
                                <div class="slide-button-container">
                                    <button class="slide-button-next slide-button btn" data-slider-next-carrousel-left aria-label="<?= esc_attr__('Image suivante', 'theme_base'); ?>" title="<?= esc_attr__('Image suivante', 'theme_base'); ?>">
                                        <?= Base::inline_svg_from_attachment($right_arrow) ?: Base::inline_svg('arrow-right.svg'); ?>
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <div class="section-carrousel-left-content">
                    <?php if (!empty($content['wysiwyg'])) : ?>
                        <div class="content-wysiwyg">
                            <?= wpautop($content['wysiwyg']); ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($content['items'])) : ?>
                        <ul class="bullet-list">
                            <?php foreach ($content['items'] as $item) : ?>
                                <li><?= $item['text']; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <?php if (!empty($content['button']['url'])) : ?>
                        <div class="button-background-primary">
                            <a href="<?= esc_url($content['button']['url']); ?>" class="btn" <?= !empty($content['button']['target']) ? 'target="' . esc_attr($content['button']['target']) . '"' : ''; ?>><?= $content['button']['title']; ?></a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>