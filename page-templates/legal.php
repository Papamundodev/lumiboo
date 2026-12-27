<?php
/*
Template Name: Legal
*/

get_header();
$theme_template_name = basename(__FILE__, ".php");
?>

<main id="main-<?= $theme_template_name ?>" class="main" role="main">
    <?php while (have_posts()) : the_post(); ?>
        <section class="section-legal" aria-labelledby="section-legal-title">
            <div class="container">
                <div class="section-header">
                    <h1 id="section-legal-title" class="section-title"><?= get_the_title(); ?></h1>
                    <p class="section-legal-updated">
                        <?= esc_html(sprintf(__('Dernière mise à jour : %s', 'lumiboo'), get_the_modified_date('d.m.Y'))); ?>
                    </p>
                </div>
                <div class="content-wysiwyg">
                    <?= apply_filters('the_content', get_the_content()); ?>
                </div>
            </div>
        </section>
    <?php endwhile; ?>
</main>

<?php
get_footer();
