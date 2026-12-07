<?php

use Theme_base\Base;

$section_step_enum = $args['section_step_enum'] ?? [];
$deco = file_get_contents(get_template_directory() . '/resources/images/decoX.svg');
?>

<?php if (!empty($section_step_enum)) : ?>
    <section class="section-step-enum" aria-labelledby="section-step-enum-title">
        <div class="container">
            <div class="section-step-enum-header section-header">
                <?php if (!empty($section_step_enum['title'])) : ?>
                    <h2 id="section-step-enum-title" class="section-title"><?= strip_tags($section_step_enum['title'], '<strong>'); ?></h2>
                <?php endif; ?>
                <?php if (!empty($section_step_enum['wysiwyg'])) : ?>
                    <div class="content-wysiwyg">
                        <?= wpautop($section_step_enum['wysiwyg']); ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php if (!empty($section_step_enum['items'])) : ?>
                <div class="items" data-col="<?= !empty($section_step_enum['columns']) ? $section_step_enum['columns'] : 3 ?>">
                    <?php foreach ($section_step_enum['items'] as $item) : ?>
                        <div class="item">
                            <div class="icon-container-tertiary-xl whimsy">
                                <?php if (!empty($item['image'])) : ?>
                                    <div class="icon">
                                        <?= Base::inline_svg_from_attachment($item['image'] ?? null); ?>
                                    </div>
                                <?php endif; ?>
                                <?php for ($i = 0; $i < 6; $i++) : ?>
                                    <div class="deco"><?= $deco; ?></div>
                                <?php endfor; ?>
                                <div class="count"></div>
                            </div>
                            <h3 class="title"><?= $item['text']; ?></h3>
                            <div class="content-wysiwyg">
                                <?= wpautop($item['wysiwyg']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($section_step_enum['button']['url'])) : ?>
                <div class="button-container">
                    <div class="button-background-primary">
                        <a href="<?= $section_step_enum['button']['url']; ?>" class="btn" <?= !empty($section_step_enum['button']['target']) ? 'target="' . $section_step_enum['button']['target'] . '"' : ''; ?>><?= $section_step_enum['button']['title']; ?></a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>