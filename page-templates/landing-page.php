<?php
/*
Template Name: Landing Page
*/

get_header();
$object = get_queried_object();
$theme_template_name = basename(__FILE__, ".php");

$section_title_description = get_field('section_title_description', $object->ID) ?: [];
add_action('theme_after_contact_form', function () use ($section_title_description): void {
    get_template_part('partials/section/title-description', null, [
        'section_title_description' => $section_title_description,
        'class' => 'section-landing-wysiwyg',
    ]);
});
?>

<main id="main-<?= $theme_template_name ?>" class="main" role="main">

    <?php get_template_part('partials/section/hero', null, ['section_hero' => get_field('section_intro', $object->ID) ?: []]); ?>

    <?php do_action('theme_banner_render'); ?>

    <?php get_template_part('partials/section/values', null, ['section_values' => get_field('section_values', $object->ID) ?: []]); ?>

    <?php get_template_part('partials/section/step-enum', null, ['section_step_enum' => get_field('section_step_enum', $object->ID) ?: []]); ?>

    <?php get_template_part('partials/section/carrousel-left', null, ['section_carrousel_left' => get_field('section_carrousel_left', $object->ID) ?: []]); ?>

    <?php get_template_part('partials/section/products-table', null, ['section_products_table' => get_field('section_products_table', $object->ID) ?: []]); ?>

    <?php get_template_part('partials/section/reviews', null, ['section_reviews' => get_field('section_trustindex_slider', $object->ID) ?: []]); ?>

    <?php get_template_part('partials/section/image-builder', null, ['section_image_left_builder' => get_field('section_image_left_builder', $object->ID) ?: []]); ?>

</main>

<?php get_footer(); ?>
