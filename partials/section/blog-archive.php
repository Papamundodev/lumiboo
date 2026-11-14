<?php
$page_for_posts = (int) get_option('page_for_posts');
$section_intro = $args['section_intro'] ?? [];
$terms = $args['terms'] ?? [];
$active_term = $args['active_term'] ?? null;
$label = $args['label'] ?? get_the_title($page_for_posts);
$search_form = $args['search_form'] ?? false;
$empty_message = $args['empty_message'] ?? '';
?>

<?php if (!empty($section_intro)) : ?>
    <?php get_template_part('partials/section/intro', null, ['section_intro' => $section_intro]); ?>
<?php endif; ?>

<?php if ($search_form) : ?>
    <?php get_template_part('partials/section/search-form'); ?>
<?php endif; ?>

<?php if (!empty($terms)) : ?>
    <section class="section-taxonomies" aria-label="<?= esc_attr__('Tags', 'theme_base'); ?>">
        <div class="container">
            <ul class="tags-list">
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

<section id="section-home-blog" class="section-left-right section-blog-posts" aria-label="<?= esc_attr($label); ?>">
    <div class="container">
        <?php if (!have_posts() && !empty($empty_message)) : ?>
            <div class="blog-empty content-wysiwyg">
                <?= wpautop($empty_message); ?>
            </div>
        <?php endif; ?>
        <?php $index = 0;
        while (have_posts()) : the_post();
            $post_tags = get_the_terms(get_the_ID(), 'post_tag');
            $post_tags = (! $post_tags || is_wp_error($post_tags)) ? [] : $post_tags;
            $featured_image = get_the_post_thumbnail_url(get_the_ID(), 'large');
            $alt_text = get_post_meta(get_post_thumbnail_id(), '_wp_attachment_image_alt', true);
            $excerpt = get_the_excerpt() ?: get_the_content();
        ?>
            <article class="section-left-right-container <?= $index % 2 === 0 ? 'container-left' : 'container-right'; ?><?= $featured_image ? '' : ' no-image'; ?>">
                <?php if ($index % 2 === 1) : ?>
                    <div class="section-img animation-moving">
                        <div class="flying-img-container-primary">
                            <?php echo file_get_contents(get_template_directory() . '/resources/images/decoX.svg'); ?>
                        </div>
                        <div class="flying-img-container-secondary">
                            <?php echo file_get_contents(get_template_directory() . '/resources/images/decoX.svg'); ?>
                        </div>
                        <div class="flying-img-container-tertiary">
                            <?php echo file_get_contents(get_template_directory() . '/resources/images/decoX.svg'); ?>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="inner-container">
                    <div class="section-left-right-content">
                        <h2 class="post-title">
                            <a href="<?= get_permalink(); ?>"><?= get_the_title(); ?></a>
                        </h2>
                        <?php if (!empty($post_tags)) : ?>
                            <ul class="tags-list">
                                <?php foreach ($post_tags as $term) : ?>
                                    <li class="button-tag">
                                        <a href="<?= esc_url(get_term_link($term)); ?>" class="btn"><?= $term->name; ?></a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <?php if (!empty($excerpt)) : ?>
                            <div class="content-wysiwyg">
                                <?= wpautop(wp_trim_words($excerpt, 40, '...')); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php if ($featured_image) : ?>
                        <div class="img-container">
                            <img src="<?= esc_url($featured_image); ?>" alt="<?= esc_attr($alt_text); ?>" loading="lazy">
                        </div>
                    <?php endif; ?>
                </div>
            </article>
        <?php $index++;
        endwhile; ?>
        <?php wp_reset_postdata(); ?>
        <?php get_template_part('pagination', null, ['id' => 'section-home-blog', 'first_last' => false]); ?>
    </div>
</section>

<?php $section_products = get_field('section_products', $page_for_posts) ?: []; ?>
<?php get_template_part('partials/section/products', null, ['title' => $section_products['title'] ?? '']); ?>
