<?php
$page_for_posts = (int) get_option('page_for_posts');
$object = get_queried_object();
if (! $object instanceof WP_Term) {
    return;
}

$blog_intro = get_field('section_intro', $page_for_posts) ?: [];
$section_intro = [
    'title' => $object->name,
    'wysiwyg' => $object->description ?: ($blog_intro['wysiwyg'] ?? ''),
    'image' => $blog_intro['image'] ?? null,
];

$is_post_tag = $object->taxonomy === 'post_tag';
if ($is_post_tag) {
    $terms = get_field('section_taxonomies', $page_for_posts) ?: [];
    if (!in_array((int) $object->term_id, array_map(fn($term) => (int) $term->term_id, $terms), true)) {
        array_unshift($terms, $object);
    }
} else {
    $terms = get_terms(['taxonomy' => $object->taxonomy, 'hide_empty' => true]);
    $terms = is_wp_error($terms) ? [] : $terms;
}

get_template_part('partials/section/blog-archive', null, [
    'section_intro' => $section_intro,
    'terms' => $terms,
    'active_term' => $object,
    'label' => $object->name,
    'show_all_tags' => $is_post_tag,
]);
