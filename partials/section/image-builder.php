<?php
$section = $args['section_image_left_builder'] ?? [];
?>

<?php if (!empty($section)) : ?>
    <section class="section-image-builder" aria-labelledby="section-image-builder-title">
        <div class="container section-image-builder-container">
            <div class="section-image-builder-content">
                <?php if (!empty($section['title'])) : ?>
                    <h2 id="section-image-builder-title" class="section-title"><?= strip_tags($section['title'], '<strong>'); ?></h2>
                <?php endif; ?>
                <?php if (!empty($section['content'])) : ?>
                    <div class="content-wysiwyg">
                        <?= wpautop($section['content']); ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($section['items'])) : ?>
                    <ul class="bullet-list">
                        <?php foreach ($section['items'] as $item) : ?>
                            <li><?= $item['text']; ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <?php if (!empty($section['button']['url'])) : ?>
                    <div class="button-background-primary">
                        <a href="<?= esc_url($section['button']['url']); ?>" class="btn" <?= !empty($section['button']['target']) ? 'target="' . esc_attr($section['button']['target']) . '"' : ''; ?>><?= $section['button']['title']; ?></a>
                    </div>
                <?php endif; ?>
            </div>
            <?php if (!empty($section['image']['url'])) : ?>
                <div class="section-image-builder-image">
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
                    <div class="img-container">
                        <img src="<?= esc_url($section['image']['url']); ?>" alt="<?= esc_attr($section['image']['alt']); ?>" loading="lazy">
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>
