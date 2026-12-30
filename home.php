<?php
get_header();
$theme_template_name = basename(__FILE__, ".php");
$page_for_posts = (int) get_option('page_for_posts');
?>

<main id="main-<?= $theme_template_name ?>" class="main" role="main">
    <?php get_template_part('partials/section/blog-archive', null, [
        'section_intro' => get_field('section_intro', $page_for_posts) ?: [],
        'terms' => get_field('section_taxonomies', $page_for_posts) ?: [],
        'show_all_tags' => true,
    ]); ?>
</main>

<?php
get_footer();
