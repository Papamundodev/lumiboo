<?php

use theme_base\Base;

$section_left_right = $args['section_left_right'] ?? [];
?>

<?php if (!empty($section_left_right['items'])) : ?>
    <section class="section-left-right" aria-labelledby="section-left-right-title">
        <?php if (!empty($section_left_right['title'])) : ?>
            <div class="section-header">
                <?php if (!empty($section_left_right['title'])) : ?>
                    <h2 id="section-left-right-title" class="section-title"><?= strip_tags($section_left_right['title'], '<strong>'); ?></h2>
                <?php endif; ?>
                <?php if (!empty($section_left_right['description'])) : ?>
                    <div class="content-wysiwyg">
                        <?= wpautop($section_left_right['description']); ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <div class="section-img animation-moving">
            <div class="flying-img-container-primary">
                <?= Base::deco_svg(); ?>
            </div>
            <div class="flying-img-container-secondary">
                <?= Base::deco_svg(); ?>
            </div>
            <div class="flying-img-container-tertiary">
                <?= Base::deco_svg(); ?>
            </div>
        </div>
        <?php foreach (array_values($section_left_right['items']) as $index => $item) : ?>
            <div class="section-left-right-container <?= $index % 2 === 0 ? 'container-left reveal-item-left' : 'container-right reveal-item-right'; ?>">
                <div class="inner-container">
                    <div class="section-left-right-content">
                        <?php if (!empty($item['title'])) : ?>
                            <h3><?= strip_tags($item['title'], '<strong>'); ?></h3>
                        <?php endif; ?>
                        <?php if (!empty($item['wysiwyg'])) : ?>
                            <div class="content-wysiwyg">
                                <?= wpautop($item['wysiwyg']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="img-container">
                        <?php if (!empty($item['image'])) : ?>
                            <img src="<?= esc_url($item['image']['sizes']['portrait-medium'] ?? $item['image']['url'] ?? ''); ?>" alt="<?= esc_attr($item['image']['alt'] ?? ''); ?>" loading="lazy">
                        <?php endif; ?>
                        <?php if (!empty($item['icon']) && $index % 2 === 1) : ?>
                            <div class="badge-swiss" role="img" aria-label="<?= $item['icon']['title']; ?>">
                                <img src="<?= esc_url($item['icon']['sizes']['logo-medium'] ?? $item['icon']['url'] ?? ''); ?>" fetchpriority="high" alt="<?= esc_attr($item['icon']['alt'] ?? ''); ?>">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </section>
<?php endif; ?>