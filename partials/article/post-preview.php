<?php

use Theme_base\Base;

$preview_post = $args['post'] ?? null;
if (! $preview_post instanceof WP_Post) {
    return;
}

$title = $preview_post->post_title;
$excerpt = $preview_post->post_excerpt;
if (empty($excerpt)) {
    $excerpt = $preview_post->post_content;
}
$content = wp_trim_words($excerpt, 15, '...');
$featured_image = get_the_post_thumbnail_url($preview_post, 'square-large') ?: get_the_post_thumbnail_url($preview_post, 'full');
$alt_text = get_post_meta(get_post_thumbnail_id($preview_post), '_wp_attachment_image_alt', true);
$post_terms = get_the_terms($preview_post, 'post_tag');
$post_terms = (! $post_terms || is_wp_error($post_terms)) ? [] : $post_terms;
?>

<article role="article" class="post-preview reveal-item">
    <?php if ($featured_image) : ?>
        <div class="img-container">
            <img src="<?= esc_url($featured_image); ?>" alt="<?= esc_attr($alt_text); ?>" loading="lazy">
        </div>
    <?php endif; ?>
    <div class="post-preview-content">
        <?php if (!empty($title)) : ?>
            <h3 class="post-preview-title"><?= $title; ?></h3>
        <?php endif; ?>
        <?php if (!empty($post_terms)) : ?>
            <div class="tags-list">
                <?php foreach ($post_terms as $term) : ?>
                    <div class="button-tag">
                        <a href="<?= esc_url(get_term_link($term)); ?>" class="btn"><?= $term->name; ?></a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($content)) : ?>
            <div class="content-wysiwyg">
                <?= wpautop($content); ?>
            </div>
        <?php endif; ?>
    </div>
    <a href="<?= get_permalink($preview_post); ?>" class="btn" aria-label="<?= esc_attr(wp_strip_all_tags($title)); ?>"></a>
</article>