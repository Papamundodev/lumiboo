<?php
get_header();
$theme_template_name = basename(__FILE__, ".php");
$section_products = get_field('section_products', (int) get_option('page_for_posts')) ?: [];
?>

<main id="main-<?= $theme_template_name ?>" class="main" role="main">
    <?php while (have_posts()) : the_post();
        $attachment_id = get_the_ID();
        $is_image = wp_attachment_is_image($attachment_id);
        $description = get_the_content();
    ?>
        <?php get_template_part('partials/section/intro', null, [
            'section_intro' => [
                'title' => get_the_title(),
                'wysiwyg' => wp_get_attachment_caption($attachment_id) ?: '',
                'button' => [
                    'url' => wp_get_attachment_url($attachment_id),
                    'title' => __('Voir le fichier', 'theme_base'),
                    'target' => '_blank',
                ],
                'image' => $is_image ? [
                    'url' => wp_get_attachment_image_url($attachment_id, 'section-hero-image') ?: wp_get_attachment_image_url($attachment_id, 'full'),
                    'alt' => get_post_meta($attachment_id, '_wp_attachment_image_alt', true),
                ] : null,
            ],
            'reverse' => true,
            'meta' => get_the_date('d.m.Y'),
        ]); ?>

        <?php if (!empty($description)) : ?>
            <section aria-label="<?= esc_attr__('Description du fichier', 'theme_base'); ?>" class="section-post-content">
                <div class="container">
                    <div class="content-wysiwyg">
                        <?= apply_filters('the_content', $description); ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    <?php endwhile; ?>

    <?php get_template_part('partials/section/products', null, ['title' => $section_products['title'] ?? '']); ?>
</main>

<?php
get_footer();
