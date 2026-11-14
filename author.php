<?php
get_header();
$theme_template_name = basename(__FILE__, ".php");
$author = get_queried_object();
$blog_intro = get_field('section_intro', (int) get_option('page_for_posts')) ?: [];
?>

<main id="main-<?= $theme_template_name ?>" class="main" role="main">
    <?php get_template_part('partials/section/blog-archive', null, [
        'section_intro' => [
            'title' => $author instanceof WP_User ? $author->display_name : '',
            'wysiwyg' => $author instanceof WP_User && $author->description ? $author->description : sprintf(__('Tous les conseils écrits par %s.', 'theme_base'), $author->display_name ?? ''),
            'image' => $blog_intro['image'] ?? null,
        ],
        'label' => $author->display_name ?? '',
    ]); ?>
</main>

<?php
get_footer();
