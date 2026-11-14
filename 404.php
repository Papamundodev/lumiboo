<?php
get_header();
$theme_template_name = basename(__FILE__, ".php");
$section_hero = get_field('section_hero', (int) get_option('page_on_front')) ?: [];
$section_products = get_field('section_products', (int) get_option('page_for_posts')) ?: [];
?>

<main id="main-<?= $theme_template_name ?>" class="main" role="main">
    <?php get_template_part('partials/section/intro', null, [
        'section_intro' => [
            'title' => __('<strong>Oups,</strong> cette page est introuvable', 'theme_base'),
            'wysiwyg' => __('La page que vous cherchez a peut-être été déplacée ou n’existe plus. Retournez à l’accueil ou découvrez nos photobooths ci-dessous.', 'theme_base'),
            'button' => [
                'url' => home_url('/'),
                'title' => __('Retour à l\'accueil', 'theme_base'),
                'target' => '',
            ],
            'image' => $section_hero['image'] ?? null,
        ],
    ]); ?>

    <?php get_template_part('partials/section/products', null, ['title' => $section_products['title'] ?? '']); ?>
</main>

<?php
get_footer();
