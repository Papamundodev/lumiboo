<?php

use Theme_base\Base;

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
?>

<div class="product-preview-featured ">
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
        <?php if ($preview_image) : ?>
            <div class="product-preview-featured-footer-image">
                <img src="<?= $preview_image['url']; ?>" alt="<?= $preview_image['alt']; ?>">
            </div>
        <?php elseif ($preview_options) : ?>
            <div class="product-preview-featured-footer-options">
                <?php if ($preview_options['title']) : ?>
                    <h3 class=""><?= strip_tags($preview_options['title'], '<strong>');  ?></h3>
                <?php endif; ?>
                <?php if ($preview_options['text']) : ?>
                    <div class="content-wysiwyg">
                        <?= wpautop($preview_options['text']); ?>
                    </div>
                <?php endif; ?>
                <?php if ($preview_options['price']) : ?>
                    <div class="product-preview-featured-footer-options-price">
                        <div>
                            <span class="product-preview-featured-footer-options-price-prefix"><?= $preview_options['price']['prefix']; ?></span>
                            <span class="product-preview-featured-footer-options-price-value"><?= $preview_options['price']['value']; ?></span>
                        </div>
                        <span class="product-preview-featured-footer-options-price-suffix"><?= $preview_options['price']['suffix']; ?></span>
                    </div>
                <?php endif; ?>
                <?php if ($preview_options['items']) : ?>
                    <ul class="product-preview-featured-footer-options-items">
                        <?php foreach ($preview_options['items'] as $item) : ?>
                            <li class="product-preview-featured-footer-options-item">
                                <?php if ($list_icon) : ?>
                                    <span class="bullet-icon" aria-hidden="true"><?= $list_icon; ?></span>
                                <?php endif; ?>
                                <span class="product-preview-featured-footer-options-item-title"><?= $item['title']; ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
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
        <?php endif; ?>
    </div>
</div>