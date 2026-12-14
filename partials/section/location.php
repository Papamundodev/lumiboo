<?php

use Theme_base\Base;

$section_location = get_field('section_location', 'option') ?? [];
$location_text = $args['location_text'] ?? $section_location['wysiwyg'];
$location_icon = get_field('location_icon', "option") ?? [];
$class = $args['class'] ?? '';
?>

<?php if (!empty($section_location['items'])) : ?>
    <div class="items">
        <?php foreach ($section_location['items'] as $item) : ?>
            <div class="item">
                <?php if (!empty($item['link']['url'])) : ?>
                    <?php if (!empty($location_icon)) : ?>
                        <div class="svg-container">
                            <?= Base::inline_svg_from_attachment($location_icon) ?? Base::inline_svg('location-icon.svg'); ?>
                        </div>
                    <?php endif; ?>
                    <div class="title">
                        <?= $item['link']['title']; ?>
                    </div>
                    <a href="<?= $item['link']['url']; ?>" aria-label="<?= esc_attr($item['link']['title'] ?? ''); ?>" <?= !empty($item['link']['target']) ? 'target="' . $item['link']['target'] . '"' : ''; ?>></a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>