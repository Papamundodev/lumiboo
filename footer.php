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

<?php if (!is_home() && !is_front_page() && !is_search() && !is_cart() && !is_checkout() && !is_category() && !is_tag() && !is_author() && !is_post_type_archive('faq') && !is_page_template('page-templates/landing-page.php') && !(is_tax() && !(function_exists('is_product_taxonomy') && is_product_taxonomy())) && !is_single()) : ?>
    <section aria-labelledby="section-recent-posts-title" class="section-recent-posts">
        <div class="container">
            <?php
            $args = array(
                'post_type' => 'post',
                'post_status' => 'publish',
                'post__not_in' => !empty($object->ID) ? [(int) $object->ID] : [],
                'posts_per_page' => 3,
                'orderby' => 'date',
                'order' => 'DESC',
            );
            if (!empty($tax_query)) {
                $args['tax_query'] = $tax_query;
            }
            $query = new WP_Query($args);
            $items = $query->posts;

            $section_recent_posts_title = get_field('section_recent_post_title', 'option') ?: null;
            ?>
            <?php if (!empty($items)) : ?>
                <?php if (!empty($section_recent_posts_title)) : ?>
                    <div class="section-header">
                        <h2 id="section-recent-posts-title" class="section-title"><?= strip_tags($section_recent_posts_title, '<strong>'); ?></h2>
                    </div>
                <?php endif; ?>
                <div class="posts-grid">
                    <?php foreach ($items as $post) : setup_postdata($post); ?>
                        <?php get_template_part('partials/article/post-preview', null, ['post' => $post]); ?>
                    <?php endforeach;
                    wp_reset_postdata(); ?>
                </div>
                <div class="button-wrapper">
                    <div class="button-background-primary">
                        <a href="<?= get_permalink(get_option('page_for_posts')); ?>" target="_self" class=" btn"><?= __('Découvrir nos conseils', 'theme_base'); ?>
                        </a>
                    </div>
                </div>
            <?php endif; ?>
    </section>
<?php endif; ?>

<?php
$section_faq = get_field('section_faq', 'option');
$has_faq = class_exists(\FaqPlugin\Faq::class) && \FaqPlugin\Faq::shouldRender();
if (!empty($section_faq) && $has_faq) {
?>
    <section aria-labelledby="section-faq-title" class="section-faq">
        <div class="container">
            <div class="section-faq-header section-header">
                <h2 id="section-faq-title" class="section-title"><?= strip_tags($section_faq['title'], '<strong>'); ?></h2>
                <?php if (!empty($section_faq['text'])) : ?>
                    <div class="content-wysiwyg">
                        <?= wpautop($section_faq['text']); ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php do_action('theme_faq_render'); ?>
            <?php $faq_archive_link = get_post_type_archive_link('faq'); ?>
            <?php if ($faq_archive_link && !is_post_type_archive('faq')) : ?>
                <div class="read-more-wrapper">
                    <a href="<?= esc_url($faq_archive_link); ?>" class="read-more"><?= __('En savoir plus', 'theme_base'); ?></a>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php }
do_action('theme_faq_render');
?>


<?php if (!(function_exists('is_checkout') && is_checkout()) && !(function_exists('is_account_page') && is_account_page())) :
    $form_title = function_exists('get_field') ? get_field('form_title', 'option') : '';
    $form_image = function_exists('get_field') ? get_field('form_preview_image', 'option') : null;
    $form_image_url = is_array($form_image) ? ($form_image['url'] ?? '') : '';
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
            </div>
        </div>
    </section>
<?php endif; ?>

<?php do_action('theme_after_contact_form'); ?>

<?php $section_event_gallery = get_field('section_event_gallery', $object) ?: null;
if (!empty($section_event_gallery)) :
?>
    <section class="section-event-gallery container">
        <div class="section-event-gallery-header">
            <h2 class="section-title"><?= strip_tags($section_event_gallery['title'], '<strong>'); ?></h2>
        </div>
        <?php if (!empty($section_event_gallery['gallery_links'])) : ?>
            <div class="section-event-gallery-content">
                <?php foreach ($section_event_gallery['gallery_links'] as $image) : ?>
                    <div class="img-container-wrapper">
                        <div class="img-container">
                            <img src="<?= $image['image']['url'] ?>" alt="<?= $image['image']['alt'] ?>">
                        </div>

                        <div class="img-title"><?= $image['link']['title'] ?></div>
                        <a href="<?= $image['link']['url'] ?>" target="<?= $image['link']['target'] ?>"></a>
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
            <div class="section-footer-wrapper">
                <div class="footer-left">
                    <?php if (!empty($section_footer['content'])) : ?>
                        <div class="footer-content">
                            <?php if (!empty($section_footer['content']['logo'])) : ?>
                                <div class="footer-logo logo-container">
                                    <img src="<?= $section_footer['content']['logo']['url'] ?>" alt="<?= $section_footer['content']['logo']['alt'] ?? 'Logo' ?>">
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
                        ?>
                        <?php if (!empty($section_footer['contact'])) : ?>
                            <div class="footer-menu menu-contact">
                                <?php if (!empty($section_footer['contact']['title'])) : ?>
                                    <h3><?= $section_footer['contact']['title']; ?></h3>
                                <?php endif; ?>
                                <div class="footer-contact-items">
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

<div class="icon-container-secondary scroll-top-container">
    <a href="#" id="scroll-top" class="scroll-top btn" title="<?= __('Scroll to top', 'theme_base'); ?>">
        <?= Base::inline_svg('arrow-up.svg'); ?>
    </a>
</div>

<?php wp_footer();
