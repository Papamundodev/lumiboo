<?php
/*
Template Name: About
*/

use Theme_base\Base;

get_header();
$object = get_queried_object();
$theme_template_name = basename(__FILE__, ".php");
$title = get_the_title();
$content = get_the_content();
?>

<main id="main-<?= $theme_template_name ?>" class="main" role="main">

    <?php
    $section_intro = get_field('section_intro', $object->ID) ?: [];
    if (!empty($section_intro)) : ?>
        <?php get_template_part('partials/section/intro', null, ['section_intro' => $section_intro]); ?>
    <?php endif; ?>

    <?php
    $section_title_description = get_field('section_title_description', $object->ID) ?: [];
    if (!empty($section_title_description)) : ?>
        <section class="section-title-description" aria-labelledby="section-title-description-title">
            <div class="container">
                <?php if (!empty($section_title_description['title'])) : ?>
                    <h2 id="section-title-description-title" class="section-title"><?= $section_title_description['title']; ?></h2>
                <?php endif; ?>
                <?php if (!empty($section_title_description['wysiwyg'])) : ?>
                    <div class="content-wysiwyg">
                        <?= wpautop($section_title_description['wysiwyg']); ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php
    /**
     * La section "chiffres clés" est fournie par le mu-plugin `odometer`.
     * Sans cet appel, elle serait rendue automatiquement dans wp_footer().
     */
    $section_chiffres = get_field('section_chiffres', $object->ID) ?: [];
    if (!empty($section_chiffres)) : ?>
        <section class="section-chiffre" aria-labelledby="section-chiffres-title">
            <div class="container">
                <?php if (!empty($section_chiffres['title'])) : ?>
                    <h2 id="section-chiffres-title"><?= $section_chiffres['title']; ?></h2>
                <?php endif; ?>
                <div class="chiffres-wrapper">
                    <?php do_action('theme_odometer_render'); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php
    $section_left_right = get_field('section_left_right', $object->ID) ?: [];
    if (!empty($section_left_right)) : ?>
        <section class="section-left-right" aria-labelledby="section-left-right-title">
            <?php if (!empty($section_left_right['title'])) : ?>
                <div class="section-header">
                    <h2 id="section-left-right-title" class="section-title"><?= strip_tags($section_left_right['title'], '<strong>'); ?></h2>
                    <?php if (!empty($section_left_right['description'])) : ?>
                        <div class="content-wysiwyg">
                            <?= wpautop($section_left_right['description']); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <?php $index = 0;
            foreach ($section_left_right['items'] as $item) : ?>
                <div class="section-left-right-container <?= $index % 2 === 0 ? 'container-left' : 'container-right'; ?>">
                    <div class="inner-container">
                        <div class="section-left-right-content">
                            <?php if (!empty($item['title'])) : ?>
                                <h3><?= strip_tags($item['title'], '<strong>'); ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($item['wysiwyg'])) : ?>
                                <div class="content-wysiwyg">
                                    <?= wpautop($item['wysiwyg']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="img-container">
                            <?php if (!empty($item['image'])) : ?>
                                <img src="<?= $item['image']['url']; ?>" alt="<?= $item['image']['alt']; ?>">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php $index++;
            endforeach; ?>
        </section>
    <?php endif; ?>

    <?php
    $section_authors = get_field('section_authors', $object->ID) ?: [];
    if (!empty($section_authors)) : ?>
        <section class="section-authors" aria-labelledby="section-authors-title">
            <div class="container">
                <?php if (!empty($section_authors['title'])) : ?>
                    <div class="section-header">
                        <h2 id="section-authors-title" class="section-title"><?= strip_tags($section_authors['title'], '<strong>'); ?></h2>
                    </div>
                <?php endif; ?>
                <div class="section-authors-container">
                    <?php foreach ($section_authors['items'] as $item) : ?>
                        <div class="section-authors-card">
                            <?php if (!empty($item['image'])) : ?>
                                <div class="img-container">
                                    <img src="<?= $item['image']['url']; ?>" alt="<?= $item['image']['alt']; ?>">
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($item['name'])) : ?>
                                <h3><?= $item['name']; ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($item['title'])) : ?>
                                <span><?= $item['title']; ?></span>
                            <?php endif; ?>
                            <?php if (!empty($item['wysiwyg'])) : ?>
                                <div class="content-wysiwyg">
                                    <?= wpautop($item['wysiwyg']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php
    $section_trustindex_slider = get_field('section_trustindex_slider', $object->ID) ?: [];
    if (!empty($section_trustindex_slider)) : ?>
        <section class="section-trustindex-slider" aria-labelledby="section-trustindex-slider-title">
            <div class="container">
                <div class="section-trustindex-slider-container">
                    <?php if (!empty($section_trustindex_slider['title'])) : ?>
                        <div class="section-header">
                            <h2 id="section-trustindex-slider-title" class="section-title"><?= strip_tags($section_trustindex_slider['title'], '<strong>'); ?></h2>
                        </div>
                    <?php endif; ?>
                    <?php if (is_active_sidebar('trustindex_slider')) : ?>
                        <?php dynamic_sidebar('trustindex_slider'); ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php $section_location = get_field('section_location', $object->ID) ?? [];
    if (!empty($section_location)) : ?>
        <section class="section-location" aria-labelledby="section-location-title">
            <div class="container">
                <?php if (!empty($section_location['title'])) : ?>
                    <div class="section-header">
                        <h2 id="section-location-title" class="section-title"><?= strip_tags($section_location['title'], '<strong>'); ?></h2>
                    </div>
                <?php endif; ?>
                <?php if (!empty($section_location['wysiwyg'])) : ?>
                    <div class="content-wysiwyg">
                        <?= wpautop($section_location['wysiwyg']); ?>
                    </div>
                <?php endif; ?>
                <?php get_template_part('partials/section/location', null, ['section_location' => $section_location]); ?>
            </div>
        </section>
    <?php endif; ?>

    <?php $section_products = get_field('section_products', $object->ID) ?: []; ?>
    <?php get_template_part('partials/section/products', null, ['title' => $section_products['title'] ?? '']); ?>

</main>

<?php
get_footer();
