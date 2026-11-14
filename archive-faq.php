<?php
get_header();
$theme_template_name = basename(__FILE__, ".php");
$blog_intro = get_field('section_intro', (int) get_option('page_for_posts')) ?: [];
$terms = get_terms(['taxonomy' => 'faq_category', 'hide_empty' => true]);
?>

<main id="main-<?= $theme_template_name ?>" class="main" role="main">
    <?php get_template_part('partials/section/blog-archive', null, [
        'section_intro' => [
            'title' => post_type_archive_title('', false),
            'wysiwyg' => __('Retrouvez les réponses aux questions les plus fréquentes avant de réserver votre photobooth.', 'theme_base'),
            'image' => $blog_intro['image'] ?? null,
        ],
        'terms' => is_wp_error($terms) ? [] : $terms,
        'label' => post_type_archive_title('', false),
    ]); ?>
</main>

<?php
get_footer();
