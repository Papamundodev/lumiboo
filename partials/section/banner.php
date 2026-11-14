<?php
/**
 * Les logos partenaires (groupe `section_banner`) sont rendus par le mu-plugin `banner`.
 * Sans cet appel, la section serait rendue automatiquement dans wp_footer().
 */
?>

<?php do_action('theme_banner_render'); ?>
