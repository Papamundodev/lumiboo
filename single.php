<?php

use Theme_base\Base;

get_header();
$theme_template_name = basename(__FILE__, ".php");
$breadcrumbs = Base::get_breadcrumbs();
$home_icon = get_field('home_icon', 'option');
$right_chevron = get_field('right_arrow', 'option');
?>

<main id="main-<?= $theme_template_name ?>" class="main" role="main">

    <div id="breadcrumbs" class="breadcrumbs-custom container">
        <div class="svg-container home-icon">
            <?= Base::inline_svg_from_attachment($home_icon); ?>
        </div>
        <?php foreach ($breadcrumbs as $breadcrumb) : ?>
            <a href="<?= $breadcrumb['url']; ?>"><?= $breadcrumb['text']; ?></a>
            <?php if ($breadcrumb !== end($breadcrumbs)) : ?>
                <div class="svg-container separator-icon">
                    <?= Base::inline_svg_from_attachment($right_chevron); ?>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <?php if (have_posts() && get_post_type() !== 'product') : ?>

        <?php while (have_posts()) : ?>
            <?php the_post(); ?>
            <?php get_template_part('partials/article/post-full'); ?>
        <?php endwhile; ?>

    <?php endif; ?>

</main>

<?php
get_footer();
