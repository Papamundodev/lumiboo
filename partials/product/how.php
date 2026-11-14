<?php

use Theme_base\Base;

$section = $args['section_how'] ?? [];
?>

<?php if (!empty($section['items'])) : ?>
    <section class="section-product-how" aria-labelledby="section-product-how-title">
        <div class="product-how">
            <?php if (!empty($section['image']['url'])) : ?>
                <div class="product-how-image img-container">
                    <img src="<?= esc_url($section['image']['url']); ?>" alt="<?= esc_attr($section['image']['alt']); ?>" loading="lazy">
                </div>
            <?php endif; ?>
            <div class="product-how-content">
                <?php if (!empty($section['title'])) : ?>
                    <h2 id="section-product-how-title" class="section-title"><?= strip_tags($section['title'], '<strong>'); ?></h2>
                <?php endif; ?>
                <?php if (!empty($section['text'])) : ?>
                    <div class="content-wysiwyg">
                        <?= wpautop($section['text']); ?>
                    </div>
                <?php endif; ?>
                <ol class="product-how-steps">
                    <?php foreach ($section['items'] as $item) : ?>
                        <li class="product-how-step">
                            <span class="svg-container"><?= Base::inline_svg_from_attachment($item['image'] ?? null); ?></span>
                            <span class="product-how-step-text"><?= esc_html($item['text']); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ol>
                <?php if (!empty($section['button']['url'])) : ?>
                    <div class="button-background-primary">
                        <a href="<?= esc_url($section['button']['url']); ?>" class="btn" <?= !empty($section['button']['target']) ? 'target="' . esc_attr($section['button']['target']) . '"' : ''; ?>><?= esc_html($section['button']['title']); ?></a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
