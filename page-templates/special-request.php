<?php
/*
Template Name: Demandes spéciales
*/

use Theme_base\Form;

defined('ABSPATH') || exit;

get_header();

$theme_template_name = basename(__FILE__, '.php');
$config = Form::getSpecialRequestConfig();
$title = $config['title'] !== '' ? $config['title'] : get_the_title();
$intro = $config['intro'];
?>

<main id="main-<?= esc_attr($theme_template_name); ?>" class="main" role="main">
    <?php while (have_posts()) : the_post(); ?>
        <section id="section-special-request" class="section-special-request" aria-labelledby="section-special-request-title">
            <div class="container">
                <div class="section-header">
                    <?php if ($title !== '') : ?>
                        <h1 id="section-special-request-title" class="section-title"><?= wp_kses($title, ['strong' => []]); ?></h1>
                    <?php endif; ?>
                    <?php if ($intro !== '') : ?>
                        <div class="content-wysiwyg">
                            <?= wp_kses_post(wpautop($intro)); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="section-content">
                    <?php Form::renderSpecialRequestMessages(); ?>
                    <?php Form::renderSpecialRequest(); ?>
                </div>
            </div>
        </section>
    <?php endwhile; ?>
</main>

<?php
get_footer();
