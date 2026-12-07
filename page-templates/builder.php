<?php
/*
Template Name: Builder
*/

use Theme_base\Base;

get_header();
$object = get_queried_object();
$theme_template_name = basename(__FILE__, ".php");

/** partial (partials/section/…) => champ ACF du groupe "Builder — sections" */
$builder_sections = [
    'intro'             => 'section_intro',
    'values'            => 'section_values',
    'products-featured' => 'section_products',
    'step-enum'         => 'section_step_enum',
    'reviews'           => 'section_reviews',
    'left-right'        => 'section_left_right',
    'accordion'         => 'section_accordion',
    'gallery'           => 'section_gallery',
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

foreach (get_field('wysiwyg_group', $object->ID) ?: [] as $row) {
    $wysiwyg = $row['section_wysiwyg'] ?? [];
    if (Base::has_content($wysiwyg)) {
        $sections[] = [
            'partial' => 'wysiwyg',
            'args'    => ['section_wysiwyg' => $wysiwyg],
            'order'   => (int) ($wysiwyg['order'] ?? 0),
        ];
    }
}

/** Chiffres rendus par le mu-plugin odometer. `section_chiffres` est un répéteur : l'ordre de la section est celui de la première ligne. */
if (class_exists('\OdometerPlugin\Odometer') && \OdometerPlugin\Odometer::shouldRender()) {
    $section_chiffres = get_field('section_chiffres', $object->ID) ?: [];
    $sections[] = ['partial' => 'chiffres', 'args' => [], 'order' => (int) ($section_chiffres[0]['order'] ?? 0)];
}

usort($sections, fn($a, $b) => $a['order'] <=> $b['order']);
?>

<main id="main-<?= $theme_template_name ?>" class="main" role="main">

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