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
                <?php $url = $item['link']['url'] ?? ''; ?>
                <li class="product-event">
                    <div class="product-event-icon">
                        <?= Base::inline_svg_from_attachment($item['image'] ?? null); ?>
                    </div>
                    <div class="product-event-text">
                        <span><?= esc_html($item['link']['title']); ?></span>
                    </div>
                    <a href="<?= esc_url($url); ?>" class="product-event-link"></a>
                </li>
            <?php endforeach; ?>
        </ul>

    </section>
<?php endif; ?>