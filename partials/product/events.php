<?php

use Theme_base\Base;

$section = $args['section_events'] ?? [];
?>

<?php if (!empty($section['items'])) : ?>
    <section class="section-product-events" aria-labelledby="section-product-events-title">
        <div class="container">
            <?php if (!empty($section['title'])) : ?>
                <div class="section-header">
                    <h2 id="section-product-events-title" class="section-title"><?= strip_tags($section['title'], '<strong>'); ?></h2>
                </div>
            <?php endif; ?>
            <ul class="product-events">
                <?php foreach ($section['items'] as $item) : ?>
                    <?php $url = $item['link']['url'] ?? ''; ?>
                    <li class="product-event">
                        <<?= $url ? 'a href="' . esc_url($url) . '"' : 'div'; ?> class="product-event-inner">
                            <span class="product-event-icon">
                                <?= Base::inline_svg_from_attachment($item['image'] ?? null); ?>
                            </span>
                            <span class="product-event-text"><?= esc_html($item['text']); ?></span>
                        </<?= $url ? 'a' : 'div'; ?>>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>
<?php endif; ?>
