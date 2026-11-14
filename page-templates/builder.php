<?php
/*
Template Name: Builder
*/

use Theme_base\Base;

get_header();
$object = get_queried_object();
$theme_template_name = basename(__FILE__, ".php");

$section_intro = get_field('section_intro', $object->ID) ?: [];

/** partial (partials/section/…) => champ ACF du groupe "Builder — sections" */
$builder_sections = [
    'values'            => 'section_values',
    'products-featured' => 'section_products',
    'step-enum'         => 'section_step_enum',
    'reviews'           => 'section_reviews',
    'left-right'        => 'section_left_right',
    'accordion'         => 'section_accordion',
    'gallery'           => 'section_gallery',
    'carrousel-left'    => 'section_carrousel_left',
];

$sections = [];
foreach ($builder_sections as $partial => $field_name) {
    $section = get_field($field_name, $object->ID) ?: [];
    if (Base::has_content($section)) {
        $sections[] = [
            'partial' => $partial,
            'args'    => [$field_name => $section],
            'order'   => (int) ($section['order'] ?? 0),
        ];
    }
}

/** Sections fournies par les mu-plugins : leur contenu est géré dans leurs propres groupes ACF. */
if (class_exists('\BannerPlugin\Banner') && \BannerPlugin\Banner::shouldRender()) {
    $sections[] = ['partial' => 'banner', 'args' => [], 'order' => (int) get_field('section_banner_order', $object->ID)];
}
if (class_exists('\OdometerPlugin\Odometer') && \OdometerPlugin\Odometer::shouldRender()) {
    $sections[] = ['partial' => 'chiffres', 'args' => [], 'order' => (int) get_field('section_chiffres_order', $object->ID)];
}
?>

<main id="main-<?= $theme_template_name ?>" class="main" role="main">

    <?php if (Base::has_content($section_intro)) : ?>
        <?php get_template_part('partials/section/intro', null, ['section_intro' => $section_intro]); ?>
    <?php endif; ?>

    <?php if (!empty($sections)) : ?>
        <div class="builder">
            <?php foreach ($sections as $section) : ?>
                <div class="builder-section builder-section-<?= esc_attr($section['partial']); ?>" style="order: <?= $section['order']; ?>;">
                    <?php get_template_part('partials/section/' . $section['partial'], null, $section['args']); ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</main>

<?php get_footer(); ?>
