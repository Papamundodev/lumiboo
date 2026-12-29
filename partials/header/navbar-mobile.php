<?php

use Theme_base\Base;

$object = get_queried_object();
$theme_template_name = basename(__FILE__, ".php");
$theme_location = $args['theme_location'] ?? "header";
$page_for_posts = get_option('page_for_posts');
$menu_items = \Theme_base\Base::wp_get_menu_array($theme_location);
$megamenu = get_field('megamenu', $theme_location) ?? null;
?>


<?php if (is_array($menu_items) && count($menu_items) > 0): ?>
    <nav popover="manual" id="navmenu-<?= $theme_location ?>-mobile" class="navmenu navmenu-mobile container">
        <ul class="">
            <li class="nav-item nav-language">
                <?php if (class_exists('TRP_Translate_Press') && shortcode_exists('language-switcher')) : ?>
                    <?php echo do_shortcode('[language-switcher]'); ?>
                <?php endif; ?>
            </li>
            <?php foreach ($menu_items as $item): ?>
                <?php if (empty($item['children'])): ?>
                    <li class="<?= Base::get_parent_active_class($item, $object) ?> sub-nav-item">
                        <a class="nav-link"
                            href="<?= $item['url'] ?>"
                            target="<?= $item['target'] ?>"
                            rel="<?= $item['target'] === '_blank' ? 'noopener' : '' ?>"><?= $item['title'] ?></a>
                    </li>
                <?php else: ?>
                    <li class="<?= Base::get_parent_active_class($item, $object) ?> nav-item">
                        <details class="dropdown-details" name="mobile-nav">
                            <summary>
                                <span class="dropdown-title"><?= esc_html($item['title']) ?></span>
                                <div class="plusminus-button" aria-hidden="true"></div>
                            </summary>
                            <ul class="">
                                <?php foreach ($item['children'] as $child): ?>
                                    <li class="<?= Base::get_parent_active_class($child, $object) ?> sub-nav-item">
                                        <a class="nav-link"
                                            href="<?= $child['url'] ?>"
                                            title="<?= $child['title'] ?>"
                                            target="<?= $child['target'] ?>"
                                            rel="<?= $child['target'] === '_blank' ? 'noopener' : '' ?>"><?= $child['title'] ?></a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </details>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
            <li class="nav-item nav-dropdown">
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
                                        <a href="<?= esc_url($section_footer['contact']['map'] ?? ''); ?>" target="_blank" rel="noopener" aria-label="<?= esc_attr__('Voir l’adresse sur Google Maps', 'lumiboo'); ?>"></a>
                                    </div>
                                    <?php if (!empty($section_footer['contact']['phone'])) : ?>
                                        <a class="item phone" href="<?= esc_url('tel:' . preg_replace('/\s+/u', '', $section_footer['contact']['phone'])); ?>" aria-label="<?= esc_attr(sprintf(__('Appeler le %s', 'lumiboo'), $section_footer['contact']['phone'])); ?>">
                                            <?php if (!empty($phone_icon)) : ?>
                                                <div class="svg-container" aria-hidden="true">
                                                    <?= Base::inline_svg_from_attachment($phone_icon) ?? Base::inline_svg('phone.svg'); ?>
                                                </div>
                                            <?php endif; ?>
                                            <span><?= esc_html($section_footer['contact']['phone']); ?></span>
                                        </a>
                                    <?php endif; ?>
                                    <div class="item mail">
                                        <?php if (!empty($mail_icon)) : ?>
                                            <div class="svg-container">
                                                <?= Base::inline_svg_from_attachment($mail_icon) ?? Base::inline_svg('mail.svg'); ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (!empty($section_footer['contact']['mail'])) : ?>
                                            <span><?= $section_footer['contact']['mail']; ?></span>
                                        <?php endif; ?>
                                        <a href="mailto:<?= $section_footer['contact']['mail']; ?>" aria-label="<?= esc_attr(sprintf(__('Écrire à %s', 'lumiboo'), $section_footer['contact']['mail'] ?? '')); ?>"></a>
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
                                        <a href="<?= esc_url('https://www.instagram.com/' . ltrim($section_footer['contact']['instagram'] ?? '', '@')); ?>" target="_blank" rel="noopener" aria-label="<?= esc_attr__('Lumiboo sur Instagram', 'lumiboo'); ?>"></a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
<?php endif; ?>