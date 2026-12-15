<?php

use Theme_base\Base;

$section = $args['section_events'] ?? [];
?>

<?php if (!empty($section['items'])) : ?>
    <section class="section-product-events" aria-labelledby="section-product-events-title">

        <?php if (!empty($section['title'])) : ?>
            <div class="section-header">
                <?php if (!empty($section['title'])) : ?>
                    <h2 id="section-product-events-title" class="section-title"><?= strip_tags($section['title'], '<strong>'); ?></h2>
                <?php endif; ?>
                <?php if (!empty($section['description'])) : ?>
                    <div class="content-wysiwyg">
                        <?= wpautop($section['description']); ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <ul class="product-events">
            <?php foreach ($section['items'] as $item) : ?>
                <?php
                $link  = is_array($item['link'] ?? null) ? $item['link'] : [];
                $url   = (string) ($link['url'] ?? '');
                $label = (string) (($link['title'] ?? '') !== '' ? $link['title'] : ($item['text'] ?? ''));
                ?>
                <li class="product-event reveal-item">
                    <div class="product-event-icon">
                        <?= Base::inline_svg_from_attachment($item['image'] ?? null); ?>
                    </div>
                    <div class="product-event-text">
                        <span><?= esc_html($label); ?></span>
                    </div>
                    <?php if ($url !== '') : ?>
                        <a href="<?= esc_url($url); ?>" class="product-event-link" aria-label="<?= esc_attr(sprintf(__('Découvrir : %s', 'theme_base'), wp_strip_all_tags($label))); ?>"></a>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>

    </section>
<?php endif; ?>