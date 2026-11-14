<?php
get_header();
$theme_template_name = basename(__FILE__, ".php");
?>

<main id="main-<?= $theme_template_name ?>" class="main" role="main">
    <?php get_template_part('partials/section/term-archive'); ?>
</main>

<?php
get_footer();
