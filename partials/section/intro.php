<?php

use Theme_base\Base;

$section_intro = $args['section_intro'] ?? [];
$reverse = $args['reverse'] ?? false;
$meta = $args['meta'] ?? '';
$excerpt = $args['excerpt'] ?? '';
?>

<?php if (!empty($section_intro)) : ?>
    <section id="<?= $reverse ? 'section-intro-reverse' : 'section-intro'; ?>" class="section-intro" aria-labelledby="section-intro-title">
        <div class="container section-intro-container">
            <div class="section-intro-content">
                <?php if (!empty($section_intro['title'])) : ?>
                    <h1 id="section-intro-title"><?= strip_tags($section_intro['title'], '<strong>');  ?></h1>
                <?php endif; ?>
                <?php if (!empty($meta)) : ?>
                    <p class="section-intro-meta"><?= $meta; ?></p>
                <?php endif; ?>
                <?php if (!empty($section_intro['description'])) : ?>
                    <div class="content-wysiwyg">
                        <?= wpautop($section_intro['description']); ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($excerpt)) : ?>
                    <div class="content-wysiwyg">
                        <?= wpautop($excerpt); ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($section_intro['items'])) : ?>
                    <div>
                        <ul class="bullet-list">
                            <?php foreach ($section_intro['items'] as $item) : ?>
                                <li><?= $item['text']; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <?php if (!empty($section_intro['button'])) : ?>
                    <div class="section-intro-actions">
                        <?php if (!empty($section_intro['button']['url'])) : ?>
                            <div class="button-background-primary">
                                <a href="<?= $section_intro['button']['url']; ?>" class="btn" <?= !empty($section_intro['button']['target']) ? 'target="' . $section_intro['button']['target'] . '"' : ''; ?>><?= $section_intro['button']['title']; ?></a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php if (!empty($section_intro['image']['url'])) : ?>
                <div class="section-intro-image-container">
                    <?php if (!is_single()) : ?>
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
                    <?php endif; ?>
                    <?php if (!empty($section_intro['image']['url'])) : ?>
                        <div class="section-intro-image">
                            <img src="<?= esc_url($section_intro['image']['sizes']['section-hero-image'] ?? $section_intro['image']['url']); ?>" fetchpriority="high" alt="<?= esc_attr($section_intro['image']['alt'] ?? ''); ?>">
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>