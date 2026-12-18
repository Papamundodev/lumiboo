<?php

use Theme_base\Base;
use Theme_base\Form;
use Theme_base\Woocommerce;

$object = get_queried_object();



$section_menu_footer_products = "footer-products";
$menu_items_footer_products = \Theme_base\Base::wp_get_menu_array($section_menu_footer_products) ?? [];
$section_menu_footer_help = "footer-help";
$menu_items_footer_help = \Theme_base\Base::wp_get_menu_array($section_menu_footer_help) ?? [];
$section_menu_footer_copyright = "footer-copyright";
$menu_items_footer_copyright = \Theme_base\Base::wp_get_menu_array($section_menu_footer_copyright) ?? [];
?>

<?php if (!is_home() && !is_cart() && !is_checkout() && !is_category() && !is_tag() && !is_author() && !is_post_type_archive('faq') && !is_single()) : ?>
    <?php
    $object_id = ($object instanceof \WP_Post) ? (int) $object->ID : null;
    $args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'post__not_in' => $object_id ? [$object_id] : [],
        'posts_per_page' => 10,
        'orderby' => 'date',
        'order' => 'DESC',
    );
    $query = new WP_Query($args);
    $section_posts = $object_id ? (get_field('section_posts', $object_id) ?: null) : null;
    $items = !empty($section_posts['posts']) ? $section_posts['posts'] : $query->posts;
    ?>
    <?php if (!empty($items) && !empty($section_posts['title'])) : ?>
        <?php get_template_part('partials/section/posts-slider', null, [
            'posts' => $items,
            'title' => $section_posts['title'] ?? '',
            'description' => $section_posts['description'] ?? '',
            'id' => 'section-recent-posts-slider',
            'button' => true,
        ]); ?>
    <?php endif; ?>
<?php endif; ?>

<?php
$section_faq = get_field('section_faq', 'option') ?: [];
$has_faq = class_exists(\FaqPlugin\Faq::class) && \FaqPlugin\Faq::shouldRender();
if ($has_faq) {
    $faq_title = \FaqPlugin\Faq::sectionTitle((string) ($section_faq['title'] ?? ''));
    $faq_description = \FaqPlugin\Faq::sectionDescription((string) ($section_faq['text'] ?? ''));
    if ($faq_title !== '' || $faq_description !== '' || !empty($section_faq)) {
?>
        <section <?= $faq_title !== '' ? 'aria-labelledby="section-faq-title" ' : ''; ?>class="section-faq">
            <div class="container">
                <?php if ($faq_title !== '' || $faq_description !== '') : ?>
                    <div class="section-faq-header section-header">
                        <?php if ($faq_title !== '') : ?>
                            <h2 id="section-faq-title" class="section-title"><?= strip_tags($faq_title, '<strong>'); ?></h2>
                        <?php endif; ?>
                        <?php if ($faq_description !== '') : ?>
                            <div class="content-wysiwyg">
                                <?= wpautop($faq_description); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php do_action('theme_faq_render'); ?>
            </div>
        </section>
<?php
    }
}
do_action('theme_faq_render');
?>

<?php if (is_page_template('page-templates/landing-page.php')) : ?>
    <?php get_template_part('partials/section/image-builder', null, ['section_image_left_builder' => get_field('section_image_left_builder', $object->ID) ?: []]); ?>
<?php endif; ?>


<?php if (!(function_exists('is_checkout') && is_checkout()) && !is_page_template('page-templates/special-request.php')) :
    $form_title = function_exists('get_field') ? get_field('form_title', 'option') : '';
    $form_image = function_exists('get_field') ? get_field('form_preview_image', 'option') : null;
    $form_image_url = is_array($form_image) ? ($form_image['sizes']['section-hero-image'] ?? $form_image['url'] ?? '') : '';
    $form_image_alt = is_array($form_image) ? ($form_image['alt'] ?? '') : '';
?>
    <section id="section-contact-form" aria-labelledby="section-form-title" class="section-contact-form container-right">
        <div class="inner-container">
            <div class="section-content">
                <?php Form::renderMessages(); ?>
                <?php if (is_string($form_title) && $form_title !== '') : ?>
                    <h2 id="section-form-title" class="section-title"><?= strip_tags($form_title, '<strong>'); ?></h2>
                <?php endif; ?>
                <?php Form::render(); ?>
            </div>
            <div class="section-img">
                <?php if ($form_image_url !== '') : ?>
                    <div class="img-container">
                        <img src="<?= esc_url($form_image_url); ?>" alt="<?= esc_attr($form_image_alt); ?>">
                    </div>
                <?php endif; ?>
                <div class="section-img animation-moving">
                    <div class="flying-img-container-primary">
                        <?= Base::deco_svg(); ?>
                    </div>
                    <div class="flying-img-container-secondary">
                        <?= Base::deco_svg(); ?>
                    </div>
                    <div class="flying-img-container-tertiary">
                        <?= Base::deco_svg(); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php do_action('theme_after_contact_form'); ?>

<?php $section_event_gallery = get_field('section_event_gallery', $object) ?: null;
if (!empty($section_event_gallery)) :
?>
    <section class="section-event-gallery container">
        <div class="section-header">
            <h2 class="section-title"><?= strip_tags($section_event_gallery['title'], '<strong>'); ?></h2>
            <div class="section-img animation-moving">
                <div class="flying-img-container-primary">
                    <?= Base::deco_svg(); ?>
                </div>
                <div class="flying-img-container-secondary">
                    <?= Base::deco_svg(); ?>
                </div>
                <div class="flying-img-container-tertiary">
                    <?= Base::deco_svg(); ?>
                </div>
            </div>
        </div>
        <?php if (!empty($section_event_gallery['gallery_links'])) : ?>
            <div class="section-event-gallery-content">
                <?php foreach ($section_event_gallery['gallery_links'] as $image) : ?>
                    <div class="img-container-wrapper">
                        <div class="img-container">
                            <img src="<?= esc_url($image['image']['sizes']['event-gallery-image'] ?? $image['image']['url'] ?? ''); ?>" alt="<?= esc_attr($image['image']['alt'] ?? ''); ?>">
                        </div>

                        <div class="img-title"><?= $image['link']['title'] ?></div>
                        <a href="<?= $image['link']['url'] ?>" target="<?= $image['link']['target'] ?>" aria-label="<?= esc_attr($image['link']['title'] ?? ''); ?>"></a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>

<footer>
    <?php
    $section_footer = get_field('section_footer', 'option');
    ?>
    <?php if (!empty($section_footer)) : ?>
        <section class="section-footer container">
            <?php if (!empty(is_front_page())) : ?>
                <div class="section-img animation-moving">
                    <div class="flying-img-container-primary">
                        <?= Base::deco_svg(); ?>
                    </div>
                    <div class="flying-img-container-secondary">
                        <?= Base::deco_svg(); ?>
                    </div>
                    <div class="flying-img-container-tertiary">
                        <?= Base::deco_svg(); ?>
                    </div>
                </div>
            <?php endif; ?>
            <div class="section-footer-wrapper">
                <div class="footer-left">
                    <?php if (!empty($section_footer['content'])) : ?>
                        <div class="footer-content">
                            <?php if (!empty($section_footer['content']['logo'])) : ?>
                                <div class="footer-logo logo-container">
                                    <img src="<?= esc_url($section_footer['content']['logo']['sizes']['logo-medium'] ?? $section_footer['content']['logo']['url'] ?? ''); ?>" alt="<?= esc_attr($section_footer['content']['logo']['alt'] ?? 'Logo'); ?>">
                                </div>
                            <?php endif; ?>
                            <div class="content-wysiwyg">
                                <?= wpautop($section_footer['content']['wysiwyg']); ?>
                            </div>
                            <?php if (!empty($section_footer['content']['link']['url'])) : ?>
                                <div class="button-container">
                                    <div class="button-background-primary">
                                        <a href="<?= $section_footer['content']['link']['url']; ?>" class="btn" <?= !empty($section_footer['content']['link']['target']) ? 'target="' . $section_footer['content']['link']['target'] . '"' : ''; ?>><?= $section_footer['content']['link']['title']; ?></a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="footer-right">
                    <div class="footer-menu-wrapper">
                        <?php if (!empty($section_footer['menu_products'])) : ?>
                            <div class="footer-menu menu-products">
                                <?php if (!empty($section_footer['menu_products']['title'])) : ?>
                                    <h3><?= $section_footer['menu_products']['title']; ?></h3>
                                <?php endif; ?>
                                <?php if (is_array($menu_items_footer_products) && count($menu_items_footer_products) > 0): ?>
                                    <nav id="navmenu-<?= $section_menu_footer_products ?>" class="navmenu navmenu-footer">
                                        <ul class="">
                                            <?php foreach ($menu_items_footer_products as $item): ?>
                                                <?php if (empty($item['children'])): ?>
                                                    <li class=" <?= Base::get_parent_active_class($item, $object) ?> nav-item">
                                                        <a class="nav-link"
                                                            href="<?= $item['url'] ?>"
                                                            target="<?= $item['target'] ?>"
                                                            rel="<?= $item['target'] === '_blank' ? 'noopener' : '' ?>"><?= $item['title'] ?></a>
                                                    </li>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </ul>
                                    </nav>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($section_footer['menu_help'])) : ?>
                            <div class="footer-menu menu-help">
                                <?php if (!empty($section_footer['menu_help']['title'])) : ?>
                                    <h3><?= $section_footer['menu_help']['title']; ?></h3>
                                <?php endif; ?>
                                <?php if (is_array($menu_items_footer_help) && count($menu_items_footer_help) > 0): ?>
                                    <nav id="navmenu-<?= $section_menu_footer_help ?>" class="navmenu navmenu-footer">
                                        <ul class="">
                                            <?php foreach ($menu_items_footer_help as $item): ?>
                                                <?php if (empty($item['children'])): ?>
                                                    <li class=" <?= Base::get_parent_active_class($item, $object) ?> nav-item">
                                                        <a class="nav-link"
                                                            href="<?= $item['url'] ?>"
                                                            target="<?= $item['target'] ?>"
                                                            rel="<?= $item['target'] === '_blank' ? 'noopener' : '' ?>"><?= $item['title'] ?></a>
                                                    </li>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </ul>
                                    </nav>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <?php
                        $phone_icon =  get_field('phone_icon', 'option') ?? [];
                        $mail_icon =  get_field('mail_icon', 'option') ?? [];
                        $instagram_icon =  get_field('instagram_icon', 'option') ?? [];
                        $location_icon =  get_field('location_icon', 'option') ?? [];
                        ?>
                        <?php if (!empty($section_footer['contact'])) : ?>
                            <div class="footer-menu menu-contact">
                                <?php if (!empty($section_footer['contact']['title'])) : ?>
                                    <h3><?= $section_footer['contact']['title']; ?></h3>
                                <?php endif; ?>
                                <div class="footer-contact-items">
                                    <?php if (!empty($section_footer['contact']['phone'])) : ?>
                                        <a class="item phone" href="<?= esc_url('tel:' . preg_replace('/\s+/u', '', $section_footer['contact']['phone'])); ?>">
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
                                        <a href="mailto:<?= $section_footer['contact']['mail']; ?>" aria-label="<?= esc_attr($section_footer['contact']['mail'] ?? ''); ?>"></a>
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
                                        <a href="<?= esc_url('https://www.instagram.com/' . ltrim($section_footer['contact']['instagram'] ?? '', '@')); ?>" target="_blank" rel="noopener" aria-label="<?= esc_attr('Instagram ' . ($section_footer['contact']['instagram'] ?? '')); ?>"></a>
                                    </div>
                                    <div class="item location">
                                        <?php if (!empty($location_icon)) : ?>
                                            <div class="svg-container">
                                                <?= Base::inline_svg_from_attachment($location_icon) ?? Base::inline_svg('location.svg'); ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($section_footer['contact']['adress']) : ?>
                                            <span><?= $section_footer['contact']['adress']; ?></span>
                                        <?php endif; ?>
                                        <a href="<?= esc_url($section_footer['contact']['map'] ?? ''); ?>" target="_blank" rel="noopener" aria-label="<?= esc_attr($section_footer['contact']['adress'] ?? __('Adresse', 'theme_base')); ?>"></a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php
                    $section_footer_location = $section_footer['location_text'] ?? [];
                    if (!empty($section_footer_location)) :
                    ?>
                        <div class="footer-location">
                            <div class="content-wysiwyg">
                                <?= wpautop($section_footer_location); ?>
                            </div>
                            <?php get_template_part('partials/section/location', null, ['class' => 'footer']); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
    <?php if (is_array($menu_items_footer_copyright) && count($menu_items_footer_copyright) > 0): ?>
        <nav id="navmenu-<?= $section_menu_footer_copyright ?>" class="navmenu navmenu-footer-copyright">
            <ul class="">
                <?php foreach ($menu_items_footer_copyright as $item): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $item['url'] ?>" target="<?= $item['target'] ?>" rel="<?= $item['target'] === '_blank' ? 'noopener' : '' ?>"><?= $item['title'] ?></a>
                    </li>
                <?php endforeach; ?>
                <li class="nav-item">Copyright <?= date('Y'); ?> <?= get_bloginfo('name'); ?></li>
            </ul>
        </nav>
    <?php endif; ?>
</footer>

<div class="icon-container-secondary-lg scroll-top-container">
    <a href="#" id="scroll-top" class="scroll-top btn" title="<?= __('Scroll to top', 'theme_base'); ?>">
        <?= Base::inline_svg_from_attachment(get_field('arrow_up', 'option')) ?: Base::inline_svg('arrow-up.svg'); ?>
    </a>
</div>

<?php wp_footer();
