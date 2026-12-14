<?php
$section = $args['section_title_description'] ?? [];
$class = $args['class'] ?? '';
?>

<?php if (!empty($section)) : ?>
    <section class="section-title-description <?= esc_attr($class); ?>" aria-labelledby="section-title-description-title">
        <div class="container">
            <div class="section-header">
                <?php if (!empty($section['title'])) : ?>
                    <h2 id="section-title-description-title" class="section-title"><?= strip_tags($section['title'], '<strong>'); ?></h2>
                <?php endif; ?>
            </div>
            <div class="section-content-wysiwyg">
                <?php if (!empty($section['wysiwyg'])) : ?>
                    <div class="content-wysiwyg">
                        <?= wpautop($section['wysiwyg']); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>