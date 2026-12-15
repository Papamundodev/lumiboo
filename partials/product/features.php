<?php

use Theme_base\Base;

$section = $args['section_features'] ?? [];
?>

<?php if (!empty($section['items'])) : ?>
    <section class="section-product-features" aria-labelledby="section-product-features-title">
        <div class="container">
            <div class="section-header">
                <?php if (!empty($section['title'])) : ?>
                    <h2 id="section-product-features-title" class="section-title"><?= strip_tags($section['title'], '<strong>'); ?></h2>
                <?php endif; ?>
                <?php if (!empty($section['text'])) : ?>
                    <div class="content-wysiwyg">
                        <?= wpautop($section['text']); ?>
                    </div>
                <?php endif; ?>
            </div>
            <ul class="product-features">
                <?php foreach ($section['items'] as $item) : ?>
                    <li class="product-feature reveal-item">
                        <div class="icon-container-primary-xl">
                            <div class="icon">
                                <?= Base::inline_svg_from_attachment($item['image'] ?? null); ?>
                            </div>
                        </div>
                        <?php if (!empty($item['title'])) : ?>
                            <h3 class="product-feature-title"><?= esc_html($item['title']); ?></h3>
                        <?php endif; ?>
                        <?php if (!empty($item['wysiwyg'])) : ?>
                            <div class="content-wysiwyg">
                                <?= wpautop($item['wysiwyg']); ?>
                            </div>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>
<?php endif; ?>