<?php

use Theme_base\Base;

$section_values = $args['section_values'] ?? [];
?>

<?php if (!empty($section_values)) : ?>
    <section class="section-values" aria-labelledby="section-values-title">
        <div class="container">
            <div class="section-values-container">
                <div class="section-values-images">
                    <?php if (!empty($section_values['image_left']['url'])) : ?>
                        <div class="img-container image-left">
                            <img src="<?= $section_values['image_left']['url']; ?>" alt="<?= $section_values['image_left']['alt']; ?>">
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($section_values['image_right']['url'])) : ?>
                        <div class="img-container image-right">
                            <img src="<?= $section_values['image_right']['url']; ?>" alt="<?= $section_values['image_right']['alt']; ?>">
                        </div>
                    <?php endif; ?>
                </div>
                <div class="section-values-content">
                    <div class="section-values-content-container section-header">
                        <?php if (!empty($section_values['title'])) : ?>
                            <h2 id="section-values-title" class="section-title"><?= strip_tags($section_values['title'], '<strong>'); ?></h2>
                        <?php endif; ?>
                        <?php if (!empty($section_values['description'])) : ?>
                            <div class="content-wysiwyg">
                                <?= wpautop($section_values['description']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="first-row">
                        <?php if (!empty($section_values['first_row'])) : ?>
                            <?php foreach ($section_values['first_row'] as $first_row) : ?>
                                <div class="section-values-first-row-container">
                                    <div class="icon-container-primary-xl">
                                        <div class="icon">
                                            <?= Base::inline_svg_from_attachment($first_row['image']); ?>
                                        </div>
                                    </div>
                                    <div class="section-values-first-row-content">
                                        <div class="title">
                                            <?= $first_row['text']; ?>
                                        </div>
                                        <div class="content-wysiwyg">
                                            <?= $first_row['wysiwyg']; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="second-row">
                <?php if (!empty($section_values['second_row'])) : ?>
                    <div class="section-values-second-row-container">
                        <?php foreach ($section_values['second_row'] as $second_row) : ?>
                            <div class="section-values-second-row-item">
                                <div class="icon-container-tertiary-xl">
                                    <div class="icon">
                                        <?= Base::inline_svg_from_attachment($second_row['image']); ?>
                                    </div>
                                </div>
                                <div class="section-values-second-row-content">
                                    <div class="title">
                                        <?= $second_row['text']; ?>
                                    </div>
                                    <div class="content-wysiwyg">
                                        <?= $second_row['wysiwyg']; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php if (!empty($section_values['button']['url'])) : ?>
                <div class="button-container">
                    <div class="button-background-primary">
                        <a href="<?= $section_values['button']['url']; ?>" class="btn" <?= !empty($section_values['button']['target']) ? 'target="' . $section_values['button']['target'] . '"' : ''; ?>><?= $section_values['button']['title']; ?></a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>
