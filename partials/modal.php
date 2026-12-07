<?php

use Theme_base\Base;

$id      = isset($args['id']) ? sanitize_html_class((string) $args['id']) : '';
$label   = isset($args['label']) && $args['label'] !== '' ? (string) $args['label'] : __('Modal', 'theme_base');
$type    = isset($args['type']) ? (string) $args['type'] : 'wysiwyg';
$partial = isset($args['partial']) ? (string) $args['partial'] : '';
$content = isset($args['content']) ? (string) $args['content'] : '';
$image   = $args['image'] ?? null;

if ($id === '') {
    return;
}

$close_icon = function_exists('get_field') ? get_field('close_icon', 'option') : null;
$image_url  = '';
$image_alt  = $label;

if ($partial === '') {
    if (is_array($image)) {
        $image_url = (string) ($image['sizes']['section-wide-image'] ?? $image['url'] ?? '');
        $image_alt = (string) ($image['alt'] ?? $label);
    } elseif (is_numeric($image)) {
        $image_url = (string) (wp_get_attachment_image_url((int) $image, 'section-wide-image') ?: wp_get_attachment_image_url((int) $image, 'full'));
        $image_alt = (string) get_post_meta((int) $image, '_wp_attachment_image_alt', true) ?: $label;
    } elseif (is_string($image)) {
        $image_url = $image;
    }

    if ($type === 'image' && $image_url === '') {
        return;
    }

    if ($type !== 'image' && $content === '') {
        return;
    }
}
?>
<dialog id="<?= esc_attr($id); ?>" class="popover" aria-label="<?= esc_attr($label); ?>">
    <div class="popover-header">
        <button type="button" data-modal-close aria-label="<?= esc_attr__('Fermer', 'theme_base'); ?>">
            <?= Base::inline_svg_from_attachment($close_icon) ?: Base::inline_svg('close.svg'); ?>
        </button>
    </div>
    <div class="popover-content">
        <?php if ($partial !== '') : ?>
            <?php get_template_part($partial, null, $args); ?>
        <?php elseif ($type === 'image') : ?>
            <div class="img-container">
                <img src="<?= esc_url($image_url); ?>" alt="<?= esc_attr($image_alt); ?>">
            </div>
        <?php else : ?>
            <div class="content-wysiwyg">
                <?= wp_kses_post($content); ?>
            </div>
        <?php endif; ?>
    </div>
</dialog>
