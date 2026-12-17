<?php

use Theme_base\Base;

$section = $args['section_how'] ?? [];
?>

<?php if (!empty($section['items'])) : ?>
    <section class="section-product-how" aria-labelledby="section-product-how-title">
        <div class="container-left">
            <div class="product-how">
                <?php if (!empty($section['image']['url'])) : ?>
                    <div class="product-how-image img-container">
                        <img src="<?= esc_url($section['image']['sizes']['section-wide-image'] ?? $section['image']['url']); ?>" alt="<?= esc_attr($section['image']['alt'] ?? ''); ?>" loading="lazy">
                    </div>
                <?php endif; ?>
                <div class="product-how-content">
                    <div class="section-header">
                        <?php if (!empty($section['title'])) : ?>
                            <h2 id="section-product-how-title" class="section-title"><?= strip_tags($section['title'], '<strong>'); ?></h2>
                        <?php endif; ?>
                        <?php if (!empty($section['text'])) : ?>
                            <div class="content-wysiwyg">
                                <?= wpautop($section['text']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="product-how-steps items">
                        <?php foreach ($section['items'] as $item) : ?>
                            <div class="product-how-step item">
                                <div class="icon-container-tertiary-lg whimsy">
                                    <div class="icon">
                                        <?= Base::inline_svg_from_attachment($item['image'] ?? null); ?>
                                    </div>
                                    <div class="deco reveal-item">
                                        <?= Base::deco_svg(); ?>
                                    </div>
                                    <div class="deco reveal-item">
                                        <?= Base::deco_svg(); ?>
                                    </div>
                                    <div class="deco reveal-item">
                                        <?= Base::deco_svg(); ?>
                                    </div>
                                </div>
                                <div class="content">
                                    <div class="count"></div>
                                    <div class="title-container">
                                        <div class="separator">.</div>
                                        <h3 class="title"><?= esc_html($item['text']); ?></h3>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if (!empty($section['button']['url'])) : ?>
                        <div class="button-container">
                            <div class="button-background-primary">
                                <a href="<?= esc_url($section['button']['url']); ?>" class="btn" <?= !empty($section['button']['target']) ? 'target="' . esc_attr($section['button']['target']) . '"' : ''; ?>><?= esc_html($section['button']['title']); ?></a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>