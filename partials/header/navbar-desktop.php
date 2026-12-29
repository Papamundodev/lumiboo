<?php

use Theme_base\Base;

$object = get_queried_object();
$theme_template_name = basename(__FILE__, ".php");
$theme_location = $args['theme_location'] ?? "header";
$menu_items = \Theme_base\Base::wp_get_menu_array($theme_location);
$megamenu = get_field('megamenu', $theme_location) ?? null;

$current_post_id = 0;
if (function_exists('is_shop') && function_exists('wc_get_page_id') && is_shop()) {
    $current_post_id = (int) wc_get_page_id('shop');
} elseif ($object instanceof \WP_Post) {
    $current_post_id = (int) $object->ID;
}

$is_current_page = static function (array $node) use ($current_post_id): bool {
    if (in_array('current-menu-item', $node['classes'] ?? [], true)) {
        return true;
    }

    return $current_post_id > 0
        && ($node['type'] ?? '') !== 'custom'
        && (int) ($node['object_id'] ?? 0) === $current_post_id;
};
?>


<?php if (is_array($menu_items) && count($menu_items) > 0): ?>
    <nav id="navmenu-<?= esc_attr($theme_location) ?>" class="navmenu navmenu-desktop" aria-label="<?= esc_attr__('Navigation principale', 'lumiboo') ?>">
        <ul class="">
            <?php foreach ($menu_items as $item): ?>
                <?php if (empty($item['children'])): ?>
                    <li class="<?= esc_attr(Base::get_parent_active_class($item, $object)) ?> nav-item">
                        <a class="nav-link"
                            href="<?= esc_url($item['url']) ?>"
                            <?= !empty($item['target']) ? 'target="' . esc_attr($item['target']) . '"' : '' ?>
                            <?= $item['target'] === '_blank' ? 'rel="noopener"' : '' ?>
                            <?= $is_current_page($item) ? 'aria-current="page"' : '' ?>><?= $item['title'] ?></a>
                    </li>
                <?php else: ?>
                    <?php $panel_id = 'megamenu-' . $theme_location . '-' . $item['ID']; ?>
                    <li class="<?= esc_attr(Base::get_parent_active_class($item, $object)) ?> nav-item nav-dropdown">
                        <div class="dropdown-hover dropdown dropdown-nav">
                            <div class="dropdown-link">
                                <button
                                    type="button"
                                    class="dropdown-title btn nav-link"
                                    aria-expanded="false"
                                    aria-controls="<?= esc_attr($panel_id) ?>"><?= $item['title'] ?></button>
                                <div class="dropdown-menu" id="<?= esc_attr($panel_id) ?>" hidden>
                                    <?php $has_products = false; ?>
                                    <ul class="">
                                        <?php foreach ($item['children'] as $child): ?>
                                            <?php $type = $child['object']->post_type ?? null; ?>
                                            <?php if (!empty($type) && $type === 'product'): ?>
                                                <?php
                                                $has_products = true;
                                                $product = $child['object'];
                                                $megamenu_image = get_field('megamenu_image', $product->ID);
                                                $megamenu_title = get_field('megamenu_title', $product->ID) ?? $child['title'];
                                                ?>
                                                <li class="<?= esc_attr(Base::get_parent_active_class($child, $object)) ?> nav-product">
                                                    <a class="nav-link"
                                                        href="<?= esc_url($child['url']) ?>"
                                                        <?= !empty($child['target']) ? 'target="' . esc_attr($child['target']) . '"' : '' ?>
                                                        <?= $child['target'] === '_blank' ? 'rel="noopener"' : '' ?>
                                                        <?= $is_current_page($child) ? 'aria-current="page"' : '' ?>>
                                                        <?php if (!empty($megamenu_image['url'])): ?>
                                                            <div class="img-container">
                                                                <img src="<?= esc_url($megamenu_image['sizes']['thumbnail'] ?? $megamenu_image['url']) ?>" alt="">
                                                            </div>
                                                        <?php endif; ?>
                                                        <div class="megamenu-title">
                                                            <span><?= strip_tags($megamenu_title, '<strong>') ?></span>
                                                            <div class="arrow-container" aria-hidden="true">
                                                                <?= Base::inline_svg_from_attachment(get_field('right_arrow', "options")) ?? Base::inline_svg('icon-primary.svg'); ?>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                            <?php else: ?>
                                                <?php
                                                $child_id = $child['object']->ID ?? 0;
                                                $megamenu_image = $child_id ? get_field('megamenu_image', $child_id) : null;
                                                $megamenu_title = ($child_id ? get_field('megamenu_title', $child_id) : null) ?? $child['title'];
                                                ?>
                                                <li class="<?= esc_attr(Base::get_parent_active_class($child, $object)) ?> nav-landing">
                                                    <a class="nav-link"
                                                        href="<?= esc_url($child['url']) ?>"
                                                        <?= !empty($child['target']) ? 'target="' . esc_attr($child['target']) . '"' : '' ?>
                                                        <?= $child['target'] === '_blank' ? 'rel="noopener"' : '' ?>
                                                        <?= $is_current_page($child) ? 'aria-current="page"' : '' ?>>
                                                        <div class="icon-container" aria-hidden="true">
                                                            <?= Base::inline_svg_from_attachment($megamenu_image) ?? Base::inline_svg('icon-primary.svg'); ?>
                                                        </div>
                                                        <div class="megamenu-title">
                                                            <span><?= strip_tags($megamenu_title, '<strong>') ?></span>
                                                        </div>
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                        <?php if ($has_products): ?>
                                            <li class="nav-product nav-product-button">
                                                <div class="button-container">
                                                    <div class="button-background-primary">
                                                        <a href="<?= esc_url(wc_get_page_permalink('shop')) ?>"
                                                            class="btn"
                                                            <?= !empty($megamenu_link['target']) ? 'target="' . esc_attr($megamenu_link['target']) . '"' : ''; ?>
                                                            <?= ($megamenu_link['target'] ?? '') === '_blank' ? 'rel="noopener"' : ''; ?>><?= esc_html__('Voir tous nos photobooths', 'lumiboo') ?></a>
                                                    </div>
                                                </div>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
            <?php $contact_panel_id = 'megamenu-' . $theme_location . '-contact'; ?>
            <li class="nav-item nav-dropdown">
                <div class="dropdown-hover dropdown dropdown-nav">
                    <div class="dropdown-link">
                        <button
                            type="button"
                            class="dropdown-title btn nav-link"
                            aria-expanded="false"
                            aria-controls="<?= esc_attr($contact_panel_id) ?>"><?= esc_html__('Contact', 'lumiboo') ?></button>
                        <div class="dropdown-menu" id="<?= esc_attr($contact_panel_id) ?>" hidden>
                            <ul class="">
                                <li class="nav-contact">
                                    <?php
                                    $section_footer = get_field('section_footer', 'option') ?? [];
                                    $phone_icon = get_field('phone_icon', 'option') ?? [];
                                    $mail_icon = get_field('mail_icon', 'option') ?? [];
                                    $location_icon = get_field('location_icon', 'option') ?? [];
                                    $instagram_icon = get_field('instagram_icon', 'option') ?? [];
                                    ?>
                                    <?php if (!empty($section_footer['contact'])) : ?>
                                        <div class="megamenu-contact">
                                            <div class="megamenu-contact-items">
                                                <a class="item location" href="<?= esc_url($section_footer['contact']['map'] ?? ''); ?>" target="_blank" rel="noopener">
                                                    <?php if (!empty($location_icon)) : ?>
                                                        <div class="svg-container" aria-hidden="true">
                                                            <?= Base::inline_svg_from_attachment($location_icon) ?? Base::inline_svg('location.svg'); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if (!empty($section_footer['contact']['adress'])) : ?>
                                                        <span><?= $section_footer['contact']['adress']; ?></span>
                                                    <?php endif; ?>
                                                </a>
                                                <a class="item phone" href="tel:<?= esc_attr(preg_replace('/\s+/', '', $section_footer['contact']['phone'] ?? '')); ?>">
                                                    <?php if (!empty($phone_icon)) : ?>
                                                        <div class="svg-container" aria-hidden="true">
                                                            <?= Base::inline_svg_from_attachment($phone_icon) ?? Base::inline_svg('phone.svg'); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if (!empty($section_footer['contact']['phone'])) : ?>
                                                        <span><?= $section_footer['contact']['phone']; ?></span>
                                                    <?php endif; ?>
                                                </a>
                                                <a class="item mail" href="mailto:<?= esc_attr($section_footer['contact']['mail'] ?? ''); ?>">
                                                    <?php if (!empty($mail_icon)) : ?>
                                                        <div class="svg-container" aria-hidden="true">
                                                            <?= Base::inline_svg_from_attachment($mail_icon) ?? Base::inline_svg('mail.svg'); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if (!empty($section_footer['contact']['mail'])) : ?>
                                                        <span><?= $section_footer['contact']['mail']; ?></span>
                                                    <?php endif; ?>
                                                </a>
                                                <a class="item instagram" href="<?= esc_url('https://www.instagram.com/' . ltrim($section_footer['contact']['instagram'] ?? '', '@')); ?>" target="_blank" rel="noopener">
                                                    <?php if (!empty($instagram_icon)) : ?>
                                                        <div class="svg-container" aria-hidden="true">
                                                            <?= Base::inline_svg_from_attachment($instagram_icon) ?? Base::inline_svg('instagram.svg'); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if (!empty($section_footer['contact']['instagram'])) : ?>
                                                        <span><?= $section_footer['contact']['instagram']; ?></span>
                                                    <?php endif; ?>
                                                </a>
                                            </div>
                                            <?php $megamenu_link = get_field('megamenu_link', 'option') ?? null; ?>
                                            <?php if ($megamenu_link): ?>
                                                <div class="button-container">
                                                    <div class="button-background-primary">
                                                        <a href="<?= esc_url(get_permalink(get_queried_object_id()) . $megamenu_link['url']); ?>"
                                                            class="btn"
                                                            <?= !empty($megamenu_link['target']) ? 'target="' . esc_attr($megamenu_link['target']) . '"' : ''; ?>
                                                            <?= ($megamenu_link['target'] ?? '') === '_blank' ? 'rel="noopener"' : ''; ?>><?= $megamenu_link['title']; ?></a>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </li>
            <li class="nav-item nav-language">
                <?php if (class_exists('TRP_Translate_Press') && shortcode_exists('language-switcher')) : ?>
                    <?php echo do_shortcode('[language-switcher]'); ?>
                <?php endif; ?>
            </li>
        </ul>
    </nav>
<?php endif; ?>