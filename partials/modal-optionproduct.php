<?php

use Theme_base\Base;

$preview_options = is_array($args['data'] ?? null) ? $args['data'] : [];
if ($preview_options === []) {
    return;
}

$price          = is_array($preview_options['price'] ?? null) ? $preview_options['price'] : [];
$items          = is_array($preview_options['items'] ?? null) ? $preview_options['items'] : [];
$list_validated = function_exists('get_field') ? (get_field('list_validated', 'options') ?? []) : [];
$list_icon      = Base::inline_svg_from_attachment($list_validated ?: 0);
?>

<div class="modal-optionproduct">
    <?php if (! empty($preview_options['title'])) : ?>
        <h3 class=""><?= strip_tags($preview_options['title'], '<strong>'); ?></h3>
    <?php endif; ?>

    <?php if (! empty($preview_options['text'])) : ?>
        <div class="content-wysiwyg">
            <?= wpautop($preview_options['text']); ?>
        </div>
    <?php endif; ?>

    <?php if (! empty($price['value'])) : ?>
        <div class="modal-optionproduct-price">
            <div class="modal-optionproduct-price-container">
                <?php if (! empty($price['prefix'])) : ?>
                    <span class="modal-optionproduct-price-prefix"><?= esc_html($price['prefix']); ?></span>
                <?php endif; ?>
                <span class="modal-optionproduct-price-value"><?= esc_html($price['value']); ?></span>
                <?php if (! empty($price['suffix'])) : ?>
                    <span class="modal-optionproduct-price-suffix"><?= esc_html($price['suffix']); ?></span>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($items !== []) : ?>
        <div class="modal-optionproduct-content">
            <ul class="modal-optionproduct-items-list">
                <?php foreach ($items as $item) : ?>
                    <li class="modal-optionproduct-item">
                        <?php if ($list_icon) : ?>
                            <span class="bullet-icon" aria-hidden="true"><?= $list_icon; ?></span>
                        <?php endif; ?>
                        <span class="modal-optionproduct-item-title"><?= esc_html($item['title'] ?? ''); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
</div>