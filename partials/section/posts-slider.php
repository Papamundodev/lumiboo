<?php

use Theme_base\Base;

$slider_posts = $args['posts'] ?? [];
$title = $args['title'] ?? '';
$description = $args['description'] ?? '';
$id = $args['id'] ?? 'section-posts-slider';
$button = $args['button'] ?? false;
$left_chevron = get_field('left_chevron', 'option');
$right_chevron = get_field('right_chevron', 'option');
?>

<?php if (is_array($slider_posts) && count($slider_posts) > 0) : ?>
    <section id="<?= esc_attr($id); ?>" aria-labelledby="<?= esc_attr($id); ?>-title" class="section-recent-posts section-posts-slider slider" data-slider-posts data-count="<?= count($slider_posts); ?>">
        <div class="container">
            <?php if (!empty($title)) : ?>
                <div class="section-header">
                    <?php if (!empty($title)) : ?>
                        <h2 id="<?= esc_attr($id); ?>-title" class="section-title"><?= strip_tags($title, '<strong>'); ?></h2>
                    <?php endif; ?>
                    <?php if (!empty($description)) : ?>
                        <div class="content-wysiwyg">
                            <?= wpautop($description); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <div class="slider-wrapper posts-wrapper" data-slider-wrapper-posts>
                <?php foreach ($slider_posts as $slider_post) : ?>
                    <div class="slide">
                        <?php get_template_part('partials/article/post-preview', null, ['post' => $slider_post]); ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if (count($slider_posts) > 1) : ?>
                <div class="wrapper-button-container">
                    <div class="slide-button-container">
                        <button class="slide-button-prev slide-button btn" data-slider-prev-posts aria-label="<?= esc_attr__('Articles précédents', 'theme_base'); ?>" title="<?= esc_attr__('Articles précédents', 'theme_base'); ?>">
                            <?= Base::inline_svg_from_attachment($left_chevron); ?>
                        </button>
                    </div>
                    <div class="slide-button-container">
                        <button class="slide-button-next slide-button btn" data-slider-next-posts aria-label="<?= esc_attr__('Articles suivants', 'theme_base'); ?>" title="<?= esc_attr__('Articles suivants', 'theme_base'); ?>">
                            <?= Base::inline_svg_from_attachment($right_chevron); ?>
                        </button>
                    </div>
                </div>
            <?php endif; ?>
            <?php if ($button) : ?>
                <div class="button-wrapper">
                    <div class="button-background-primary">
                        <a href="<?= get_permalink(get_option('page_for_posts')); ?>" class="btn"><?= __('Découvrir nos conseils', 'theme_base'); ?></a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>