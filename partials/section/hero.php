<?php
$section_hero = $args['section_hero'] ?? [];
$badge_swiss = get_field('badge_swiss', 'option');
?>

<?php if (!empty($section_hero)) : ?>
    <section id="section-intro-reverse" class="section-intro" aria-labelledby="section-intro-title">
        <div class="container section-intro-container">
            <div class="section-intro-content">
                <?php if (!empty($section_hero['title'])) : ?>
                    <h1 id="section-intro-title"><?= strip_tags($section_hero['title'], '<strong>'); ?></h1>

                <?php endif; ?>
                <div class="section-intro-actions">
                    <?php if (is_active_sidebar('trustindex')) : ?>
                        <div id="trustindex">
                            <?php dynamic_sidebar('trustindex'); ?>
                        </div>
                    <?php endif; ?>
                </div>
                <?php if (!empty($section_hero['items'])) : ?>
                    <div>
                        <ul class="bullet-list">
                            <?php foreach ($section_hero['items'] as $item) : ?>
                                <li><?= $item['text']; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <?php if (!empty($section_hero['button']['url'])) : ?>
                    <div class="button-background-primary">
                        <a href="<?= $section_hero['button']['url']; ?>" class="btn" <?= !empty($section_hero['button']['target']) ? 'target="' . $section_hero['button']['target'] . '"' : ''; ?>><?= $section_hero['button']['title']; ?></a>
                    </div>
                <?php endif; ?>
                <div class="section-img animation-moving">
                    <div class="flying-img-container-primary">
                        <?php echo file_get_contents(get_template_directory() . '/resources/images/decoX.svg'); ?>
                    </div>
                    <div class="flying-img-container-secondary">
                        <?php echo file_get_contents(get_template_directory() . '/resources/images/decoX.svg'); ?>
                    </div>
                    <div class="flying-img-container-tertiary">
                        <?php echo file_get_contents(get_template_directory() . '/resources/images/decoX.svg'); ?>
                    </div>
                </div>
            </div>
            <div class="section-intro-image-container">
                <?php if (!empty($section_hero['image']['url'])) : ?>
                    <div class="section-intro-image">
                        <?php if (!empty($badge_swiss)) : ?>
                            <div class="badge-swiss" aria-label="<?= esc_attr($badge_swiss['title'] ?? ''); ?>">
                                <img src="<?= esc_url($badge_swiss['img']['sizes']['logo-medium'] ?? $badge_swiss['img']['url']); ?>" alt="<?= esc_attr($badge_swiss['img']['alt'] ?? ''); ?>">
                            </div>
                        <?php endif; ?>
                        <img src="<?= esc_url($section_hero['image']['sizes']['section-hero-image'] ?? $section_hero['image']['url']); ?>" fetchpriority="high" alt="<?= esc_attr($section_hero['image']['alt'] ?? ''); ?>">
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>