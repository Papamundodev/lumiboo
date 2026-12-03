<?php

use Theme_base\Base;

$object = get_queried_object();
$theme_template_name = basename(__FILE__, ".php");
$theme_location = $args['theme_location'] ?? "header";
$menu_items = \Theme_base\Base::wp_get_menu_array($theme_location);
$megamenu = get_field('megamenu', $theme_location) ?? null;
?>


<?php if (is_array($menu_items) && count($menu_items) > 0): ?>
    <nav id="navmenu-<?= $theme_location ?>" class="navmenu navmenu-desktop">
        <ul class="">
            <?php foreach ($menu_items as $item): ?>
                <?php if (empty($item['children'])): ?>
                    <li class=" <?= Base::get_parent_active_class($item, $object) ?> nav-item">
                        <a class="nav-link"
                            href="<?= $item['url'] ?>"
                            target="<?= $item['target'] ?>"
                            rel="<?= $item['target'] === '_blank' ? 'noopener' : '' ?>"><?= $item['title'] ?></a>
                    </li>
                <?php else: ?>
                    <li class="<?= \Theme_base\Base::get_parent_active_class($item, $object) ?> nav-item nav-dropdown">
                        <nav aria-label="navigation" tabindex="0" class="dropdown-hover dropdown dropdown-nav">
                            <div class="dropdown-link ">
                                <div class="dropdown-title btn nav-link"><?= $item['title'] ?></div>
                                <div class="dropdown-menu">
                                    <ul class="">
                                        <?php foreach ($item['children'] as $child): ?>
                                            <?php $type = $child['object']->post_type; ?>
                                            <?php if (!empty($type) && $type === 'product'): ?>
                                                <?php
                                                $product = $child['object'];
                                                $megamenu_image = get_field('megamenu_image', $product->ID);
                                                $megamenu_title = get_field('megamenu_title', $product->ID) ?? $child['title'];
                                                ?>
                                                <li class="<?= Base::get_parent_active_class($child, $object) ?> nav-product">
                                                    <div class="img-container">
                                                        <img src="<?= $megamenu_image['url'] ?>" alt="<?= $megamenu_image['alt'] ?>">
                                                    </div>
                                                    <div class="megamenu-title">
                                                        <span><?= strip_tags($megamenu_title, '<strong>') ?></span>
                                                        <div class="arrow-container">
                                                            <?= Base::inline_svg_from_attachment(get_field('right_arrow', "options")) ?? Base::inline_svg('icon-primary.svg'); ?>
                                                        </div>
                                                    </div>
                                                    <a class="nav-link"
                                                        href="<?= $child['url'] ?>"
                                                        target="<?= $child['target'] ?>"
                                                        rel="<?= $child['target'] === '_blank' ? 'noopener' : '' ?>">
                                                    </a>
                                                </li>
                                            <?php else: ?>
                                                <?php
                                                $megamenu_image = get_field('megamenu_image', $child['object']->ID);
                                                $megamenu_title = get_field('megamenu_title', $child['object']->ID) ?? $child['title'];
                                                ?>
                                                <li class="<?= Base::get_parent_active_class($child, $object) ?> nav-landing">
                                                    <div class="icon-container">
                                                        <?= Base::inline_svg_from_attachment(get_field('megamenu_image', $child['object']->ID)) ?? Base::inline_svg('icon-primary.svg'); ?>
                                                    </div>
                                                    <div class="megamenu-title">
                                                        <span><?= strip_tags($megamenu_title, '<strong>') ?></span>
                                                    </div>
                                                    <a class="nav-link"
                                                        href="<?= $child['url'] ?>"
                                                        target="<?= $child['target'] ?>"
                                                        rel="<?= $child['target'] === '_blank' ? 'noopener' : '' ?>">
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </nav>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
            <li class=" nav-item nav-dropdown">
                <nav aria-label="navigation" tabindex="0" class="dropdown-hover dropdown dropdown-nav">
                    <div class="dropdown-link ">
                        <div class="dropdown-title btn nav-link"><?= __('Contact', 'theme_base') ?></div>
                        <div class="dropdown-menu">
                            <ul class="">
                                <li class="<?= Base::get_parent_active_class($child, $object) ?> nav-contact">
                                    <?php
                                    $section_footer = get_field('section_footer', 'option') ?? [];
                                    $phone_icon =  get_field('phone_icon', 'option') ?? [];
                                    $mail_icon =  get_field('mail_icon', 'option') ?? [];
                                    $location_icon =  get_field('location_icon', 'option') ?? [];
                                    $instagram_icon =  get_field('instagram_icon', 'option') ?? [];
                                    ?>
                                    <?php if (!empty($section_footer['contact'])) : ?>
                                        <div class="megamenu-contact">
                                            <div class="megamenu-contact-items">
                                                <div class="item location">
                                                    <?php if (!empty($location_icon)) : ?>
                                                        <div class="svg-container">
                                                            <?= Base::inline_svg_from_attachment($location_icon) ?? Base::inline_svg('location.svg'); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if (!empty($section_footer['contact']['adress'])) : ?>
                                                        <span><?= $section_footer['contact']['adress']; ?></span>
                                                    <?php endif; ?>
                                                    <a href="<?= $section_footer['contact']['map']; ?>"></a>
                                                </div>
                                                <div class="item phone">
                                                    <?php if (!empty($phone_icon)) : ?>
                                                        <div class="svg-container">
                                                            <?= Base::inline_svg_from_attachment($phone_icon) ?? Base::inline_svg('phone.svg'); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if (!empty($section_footer['contact']['phone'])) : ?>
                                                        <span><?= $section_footer['contact']['phone']; ?></span>
                                                    <?php endif; ?>
                                                    <a href="tel:<?= $section_footer['contact']['phone']; ?>"></a>
                                                </div>
                                                <div class="item mail">
                                                    <?php if (!empty($mail_icon)) : ?>
                                                        <div class="svg-container">
                                                            <?= Base::inline_svg_from_attachment($mail_icon) ?? Base::inline_svg('mail.svg'); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if (!empty($section_footer['contact']['mail'])) : ?>
                                                        <span><?= $section_footer['contact']['mail']; ?></span>
                                                    <?php endif; ?>
                                                    <a href="mailto:<?= $section_footer['contact']['mail']; ?>"></a>
                                                </div>
                                                <div class="item instagram">
                                                    <?php if (!empty($instagram_icon)) : ?>
                                                        <div class="svg-container">
                                                            <?= Base::inline_svg_from_attachment($instagram_icon) ?? Base::inline_svg('instagram.svg'); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if (!empty($section_footer['contact']['instagram'])) : ?>
                                                        <span><?= $section_footer['contact']['instagram']; ?></span>
                                                    <?php endif; ?>
                                                    <a href="https://www.instagram.com/<?= $section_footer['contact']['instagram']; ?>"></a>
                                                </div>
                                            </div>
                                            <?php $megamenu_link = get_field('megamenu_link', 'option') ?? null; ?>
                                            <?php if ($megamenu_link): ?>

                                                <div class="button-container">
                                                    <div class="button-background-primary">
                                                        <a href="<?= esc_url(get_permalink(get_queried_object_id()) . $megamenu_link['url']); ?>" class="btn" <?= !empty($megamenu_link['target']) ? 'target="' . $megamenu_link['target'] . '"' : ''; ?>><?= $megamenu_link['title']; ?></a>
                                                    </div>
                                                </div>

                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </li>
        </ul>
    </nav>
<?php endif; ?>