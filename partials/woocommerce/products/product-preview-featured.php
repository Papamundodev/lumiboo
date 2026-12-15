<?php

use Theme_base\Base;
use Theme_base\Modal;
use Theme_base\Woocommerce;

$product = $args['product'] ?? wc_get_product(get_the_ID());
$related = $args['related'] ?? false;
$preview_title = get_field('preview_title', $product->get_id()) ?? false;
$preview_prefix_price = get_field('preview_prefix_price', $product->get_id()) ?? '';
$preview_suffix_price = get_field('preview_suffix_price', $product->get_id()) ?? '';
$preview_items_list = get_field('preview_items_list', $product->get_id()) ?? [];
$preview_image = get_field('preview_image', $product->get_id()) ?? '';
$preview_options = get_field('preview_options', $product->get_id()) ?? [];
$preview_button_title = get_field('preview_button_title', $product->get_id()) ?? '';
$preview_badge = get_field('preview_badge', $product->get_id()) ?? '';
$list_validated = get_field('list_validated', "options") ?? [];
$list_icon = Base::inline_svg_from_attachment($list_validated ?: 0);
$product_color_class = Woocommerce::productColorClass($product);
$preview_print_badge = get_field('preview_print_badge', $product->get_id()) ?? '';
$preview_print_badge_background_color = $preview_print_badge['background_color'] ?? '';
$preview_print_badge_color = $preview_print_badge['color'] ?? '';
?>

<div class="reveal-item <?= esc_attr(trim('product-preview-featured ' . $product_color_class)); ?>">
    <!-- Title -->
    <div class="product-preview-featured-header">
        <?php if ($preview_title) : ?>
            <h3 class="product-title"><?= strip_tags($preview_title, '<strong>'); ?></h3>
        <?php elseif ($product->get_title()) : ?>
            <h3 class="product-title"><?= esc_html(wp_trim_words($product->get_title(), $num_words = 30, $more = '...')); ?></h3>
        <?php endif; ?>
        <?php if ($product->get_short_description()) : ?>
            <div class="content-wysiwyg">
                <?= wpautop($product->get_short_description()); ?>
            </div>
        <?php endif; ?>
        <?php if ($preview_print_badge['title']) : ?>
            <div class="product-badge-container" style="background-color: <?= $preview_print_badge_background_color; ?>">
                <span class="product-badge" style="color: <?= $preview_print_badge_color; ?>;"><?= $preview_print_badge['title']; ?></span>
            </div>
        <?php else: ?>
            <div></div>
        <?php endif; ?>
    </div>

    <?php if ($product->get_price_html()) : ?>
        <div class="product-preview-featured-price">
            <div class="product-price-container">
                <?php if ($preview_prefix_price) : ?>
                    <span class="product-price-prefix"><?= $preview_prefix_price; ?></span>
                <?php endif; ?>
                <!-- Price -->
                <span class="product-price"><?= $product->get_price_html(); ?></span>
                <?php if ($preview_suffix_price) : ?>
                    <span class="product-price-suffix"><?= $preview_suffix_price; ?></span>
                <?php endif; ?>
            </div>
            <?php if ($preview_badge) : ?>
                <div class="product-badge-container">
                    <span class="product-badge"><?= $preview_badge; ?></span>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="product-preview-featured-footer">
        <?php if (!$preview_image && $preview_options) : ?>
            <div class="product-preview-featured-footer-options" style="background-color: <?= $preview_print_badge_background_color; ?>">
                <?php if ($preview_options['title']) : ?>
                    <h3 style="color: <?= $preview_print_badge_color; ?>;"><?= strip_tags($preview_options['title'], '<strong>');  ?></h3>
                <?php endif; ?>
                <?php if ($preview_options['text']) : ?>
                    <div class="content-wysiwyg" style="color: <?= $preview_print_badge_color; ?>;">
                        <?= wpautop($preview_options['text']); ?>
                    </div>
                <?php endif; ?>
                <?php $modal_id = Modal::use('preview_options_entreprise', $product->get_id(), 'partials/modal-optionproduct'); ?>
                <?php if ($modal_id !== '') : ?>
                    <button type="button" class="modal-trigger" data-modal-open="<?= esc_attr($modal_id); ?>" aria-label="<?= esc_attr(wp_strip_all_tags($preview_options['title'] ?: __('Option entreprise', 'theme_base'))); ?>"></button>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <?php if ($preview_image) : ?>
            <div class="product-preview-featured-footer-image">
                <img src="<?= esc_url($preview_image['sizes']['featured-product-image'] ?? $preview_image['url']); ?>" alt="<?= esc_attr($preview_image['alt'] ?? ''); ?>">
            </div>
        <?php endif; ?>
        <div class="product-preview-featured-footer-content">
            <?php if ($preview_items_list) : ?>
                <ul class="product-preview-featured-items-list">
                    <?php foreach ($preview_items_list as $item) : ?>
                        <li class="product-preview-featured-item">
                            <?php if ($list_icon) : ?>
                                <span class="bullet-icon" aria-hidden="true"><?= $list_icon; ?></span>
                            <?php endif; ?>
                            <span class="product-preview-featured-item-title"><?= $item['title']; ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
    <!-- Button -->
    <?php if ($preview_button_title) : ?>
        <div class="button-wrapper">
            <div class="button-container button-background-primary">
                <a href="<?= esc_url(get_permalink($product->get_id())); ?>" class="btn">
                    <?= $preview_button_title; ?>
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>