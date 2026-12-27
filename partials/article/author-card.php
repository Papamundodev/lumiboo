<?php
$author_id = (int) ($args['author_id'] ?? 0);
$author = $author_id > 0 ? get_userdata($author_id) : false;
if (! $author) {
    return;
}

$author_data = get_field('author_data', 'user_' . $author_id);
$author_data = is_array($author_data) ? $author_data : [];
$author_bio = get_the_author_meta('description', $author_id);
$picture_url = $author_data['picture']['sizes']['portrait-medium'] ?? ($author_data['picture']['url'] ?? get_avatar_url($author_id, ['size' => 400]));
$picture_alt = $author_data['picture']['alt'] ?? '';
?>

<section class="section-left-right section-blog-posts section-author-card" aria-label="<?= esc_attr__('Auteur de l\'article', 'lumiboo'); ?>">
    <div class="container">
        <article class="section-left-right-container container-left">
            <div class="inner-container">
                <div class="section-left-right-content">
                    <h2 class="post-title">
                        <a href="<?= esc_url(get_author_posts_url($author_id)); ?>"><?= esc_html($author->display_name); ?></a>
                    </h2>
                    <?php if (!empty($author_data['profession'])) : ?>
                        <p class="author-card-profession"><?= esc_html($author_data['profession']); ?></p>
                    <?php endif; ?>
                    <?php if (!empty($author_bio)) : ?>
                        <div class="content-wysiwyg">
                            <?= wpautop($author_bio); ?>
                        </div>
                    <?php endif; ?>
                    <span class="author-card-link"><?= esc_html__('Voir tous ses articles', 'lumiboo'); ?></span>
                </div>
                <div class="img-container">
                    <img src="<?= esc_url($picture_url); ?>" alt="<?= esc_attr($picture_alt ?: $author->display_name); ?>" loading="lazy">
                </div>
            </div>
        </article>
    </div>
</section>
