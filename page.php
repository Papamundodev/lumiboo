<?php
get_header();
$theme_template_name = basename(__FILE__, ".php");
$title = get_the_title();
if (function_exists('is_wc_endpoint_url') && is_wc_endpoint_url('order-received')) {
    $title = __('Validation de votre commande', 'lumiboo');
}
$content = get_the_content();
?>

<main id="main-<?= $theme_template_name ?>" class="main" role="main">
    <div class="<?= !is_user_logged_in() ? 'container' : ''; ?>">
        <?php if (!(function_exists('is_checkout') && is_checkout() && !is_wc_endpoint_url()) && !function_exists('is_account_page') && is_account_page()) : ?>
            <h1 class="section-hero-title" "><?= esc_html($title); ?></h1>
        <?php endif; ?>

        <?php if (function_exists('is_account_page') && is_account_page() && is_user_logged_in()) : ?>
            <?php do_action('theme_account_hero'); ?>
        <?php endif; ?>

        <?php
        // WooCommerce pages (cart / checkout / account) render through their shortcodes,
        // which pick up the overrides in woocommerce/.
        if (function_exists('is_cart') && is_cart()) : ?>
            <?= do_shortcode('[woocommerce_cart]'); ?>
        <?php elseif (function_exists('is_checkout') && is_checkout()) : ?>
            <?= do_shortcode('[woocommerce_checkout]'); ?>
        <?php elseif (function_exists('is_account_page') && is_account_page()) : ?>
            <?= do_shortcode('[woocommerce_my_account]'); ?>
        <?php else : ?>
            <div class=" page-content content-wysiwyg container">
                <h1 class="section-hero-title"><?= esc_html($title); ?></h1>
                <?= apply_filters('the_content', $content); ?>
    </div>
<?php endif; ?>
</div>
</main>

<?php if (function_exists('is_checkout') && is_checkout()) : ?>
    <?php get_template_part('partials/product/reassurance', null, ['section_reassurance' => get_field('section_reassurance', get_queried_object_id()) ?: []]); ?>
<?php endif; ?>

<?php
get_footer();
