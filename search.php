<?php
get_header();
global $wp_query;
$theme_template_name = basename(__FILE__, ".php");
$blog_intro = get_field('section_intro', (int) get_option('page_for_posts')) ?: [];
$found_posts = (int) $wp_query->found_posts;
?>

<main id="main-<?= $theme_template_name ?>" class="main" role="main">
    <?php get_template_part('partials/section/blog-archive', null, [
        'section_intro' => [
            'title' => sprintf(__('<strong>Résultats</strong> pour « %s »', 'theme_base'), esc_html(get_search_query())),
            'wysiwyg' => sprintf(_n('%d résultat trouvé.', '%d résultats trouvés.', $found_posts, 'theme_base'), $found_posts),
            'image' => $blog_intro['image'] ?? null,
        ],
        'search_form' => true,
        'label' => __('Résultats de recherche', 'theme_base'),
        'empty_message' => __('Aucun résultat ne correspond à votre recherche. Essayez avec d’autres mots-clés.', 'theme_base'),
    ]); ?>
</main>

<?php
get_footer();
