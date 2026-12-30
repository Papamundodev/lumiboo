<?php
$page_for_posts = (int) get_option('page_for_posts');
$section_intro = $args['section_intro'] ?? [];
$terms = $args['terms'] ?? [];
$active_term = $args['active_term'] ?? null;
$label = $args['label'] ?? get_the_title($page_for_posts);
$search_form = $args['search_form'] ?? false;
$empty_message = $args['empty_message'] ?? '';
$show_all_tags = !empty($args['show_all_tags']) && $page_for_posts > 0;
?>

<?php if (!empty($section_intro)) : ?>
    <?php get_template_part('partials/section/intro', null, ['section_intro' => $section_intro]); ?>
<?php endif; ?>

<?php if ($search_form) : ?>
    <?php get_template_part('partials/section/search-form'); ?>
<?php endif; ?>

<?php if (!empty($terms)) : ?>
    <section class="section-taxonomies" aria-label="<?= esc_attr__('Tags', 'lumiboo'); ?>">
        <div class="container">
            <ul class="tags-list">
                <?php if ($show_all_tags) : ?>
                    <?php
                    $all_tags_label = trim((string) get_field('all_tags_label', $page_for_posts));
                    if ($all_tags_label === '') {
                        $all_tags_label = __('Tous', 'lumiboo');
                    }
                    $is_all_active = is_home();
                    ?>
                    <li class="button-tag<?= $is_all_active ? ' active' : ''; ?>">
                        <a href="<?= esc_url(get_permalink($page_for_posts)); ?>" class="btn" <?= $is_all_active ? 'aria-current="page"' : ''; ?>><?= esc_html($all_tags_label); ?></a>
                    </li>
                <?php endif; ?>
                <?php foreach ($terms as $term) : ?>
                    <?php $is_active = $active_term instanceof WP_Term && (int) $active_term->term_id === (int) $term->term_id; ?>
                    <li class="button-tag<?= $is_active ? ' active' : ''; ?>">
                        <a href="<?= esc_url(get_term_link($term)); ?>" class="btn" <?= $is_active ? 'aria-current="page"' : ''; ?>><?= $term->name; ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>
<?php endif; ?>

<section id="section-home-blog" class="section-blog-posts section-blog-posts-<?= sanitize_title($label); ?>" aria-label="<?= esc_attr($label); ?>">
    <div class="container">
        <?php if (!have_posts() && !empty($empty_message)) : ?>
            <div class="blog-empty content-wysiwyg">
                <?= wpautop($empty_message); ?>
            </div>
        <?php endif; ?>
        <div class="posts-grid">
            <?php
            while (have_posts()) : the_post();
                $post_tags = get_the_terms(get_the_ID(), 'post_tag');
                $post_tags = (! $post_tags || is_wp_error($post_tags)) ? [] : $post_tags;
                $featured_image = get_the_post_thumbnail_url(get_the_ID(), 'large');
                $alt_text = get_post_meta(get_post_thumbnail_id(), '_wp_attachment_image_alt', true);
                $excerpt = get_the_excerpt() ?: get_the_content();
            ?>
                <?php get_template_part('partials/article/post-preview', null, ['post' => get_post()]); ?>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        </div>
        <?php get_template_part('pagination', null, ['id' => 'section-home-blog', 'first_last' => false]); ?>
    </div>
</section>

<?php $section_products = get_field('section_products', $page_for_posts) ?: []; ?>
<?php get_template_part('partials/section/products', null, ['title' => $section_products['title'] ?? '']); ?>