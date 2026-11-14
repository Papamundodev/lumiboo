<?php

global $post;

$content = apply_filters('the_content', get_the_content());
$tags = get_the_terms(get_the_ID(), 'post_tag');
$tags = (! $tags || is_wp_error($tags)) ? [] : $tags;
$meta = get_the_author_meta('display_name', (int) $post->post_author);

$section_intro = get_field('section_intro', get_the_ID()) ?: [];
$featured_image_id = get_post_thumbnail_id();
$section_intro['title'] = !empty($section_intro['title']) ? $section_intro['title'] : get_the_title();
$section_intro['wysiwyg'] = !empty($section_intro['wysiwyg']) ? $section_intro['wysiwyg'] : wp_trim_words(get_the_excerpt(), 50, '...');
if (empty($section_intro['image']) && $featured_image_id) {
    $section_intro['image'] = [
        'url' => get_the_post_thumbnail_url($post, 'large'),
        'alt' => get_post_meta($featured_image_id, '_wp_attachment_image_alt', true),
    ];
}
?>

<?php get_template_part('partials/section/intro', null, ['section_intro' => $section_intro, 'reverse' => true, 'meta' => $meta]); ?>

<section class="section-taxonomies section-post-meta" aria-label="<?= esc_attr__('Informations de l\'article', 'theme_base'); ?>">
    <div class="container">
        <time class="post-date" datetime="<?= esc_attr(get_the_date('c')); ?>">
            <?= sprintf(__('Publié le %s', 'theme_base'), get_the_date('d.m.Y')); ?>
        </time>
        <?php if (!empty($tags)) : ?>
            <ul class="tags-list">
                <?php foreach ($tags as $term) : ?>
                    <li class="button-tag">
                        <a href="<?= esc_url(get_term_link($term)); ?>" class="btn"><?= $term->name; ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</section>

<section aria-label="<?= esc_attr__('Contenu de l\'article', 'theme_base'); ?>" class="section-post-content">
    <div class="container">
        <div class="content-wysiwyg">
            <?= $content; ?>
        </div>
    </div>
</section>

<?php get_template_part('partials/article/author-card', null, ['author_id' => (int) $post->post_author]); ?>

<?php
$related_posts = [];
if (!empty($tags)) {
    $tag_ids = wp_list_pluck($tags, 'term_id');
    $related_posts = (new WP_Query([
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 10,
        'post__not_in' => [get_the_ID()],
        'tag__in' => $tag_ids,
        'ignore_sticky_posts' => true,
    ]))->posts;
    usort($related_posts, function ($a, $b) use ($tag_ids) {
        $shared_a = count(array_intersect(wp_get_post_tags($a->ID, ['fields' => 'ids']), $tag_ids));
        $shared_b = count(array_intersect(wp_get_post_tags($b->ID, ['fields' => 'ids']), $tag_ids));
        return $shared_b <=> $shared_a;
    });
}
get_template_part('partials/section/posts-slider', null, [
    'posts' => $related_posts,
    'title' => get_field('section_related_post_title', 'option') ?: '',
    'id' => 'section-related-posts',
]);
?>

<?php
$section_products = get_field('section_products', (int) get_option('page_for_posts')) ?: [];
get_template_part('partials/section/products', null, ['title' => $section_products['title'] ?? '']);
?>
