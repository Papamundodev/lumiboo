<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class("") ?>>
    <?php
    if (function_exists('wp_body_open')) {
        wp_body_open();
    }

    use Theme_base\Base;
    use Theme_base\Checkout;
    ?>

    <header class="main-header">
        <div class="header-container container">

            <?php
            $logo = get_field('logo', 'option');
            ?>
            <?php if ($logo) : ?>
                <a class="logo-container" href="<?= home_url(); ?>" aria-label="<?= esc_attr(get_bloginfo('name') . ' - ' . __('Accueil', 'lumiboo')); ?>">
                    <img src="<?= esc_url($logo['sizes']['logo-medium'] ?? $logo['url']); ?>" alt="<?= esc_attr($logo['alt'] ?? 'Logo'); ?>">
                </a>
            <?php endif; ?>

            <?php get_template_part('partials/header/navbar-desktop', 'header'); ?>
            <?php get_template_part('partials/header/navbar-mobile', 'header'); ?>

            <?php if (class_exists('TRP_Translate_Press') && shortcode_exists('language-switcher')) : ?>
                <?php echo do_shortcode('[language-switcher]'); ?>
            <?php endif; ?>

            <?php get_template_part('partials/header/nav-cta', 'header'); ?>

            <div class="burger-container">
                <button title="<?= esc_attr__('Ouvrir le menu', 'lumiboo'); ?>" class="burger-container btn" popovertarget="navmenu-header-mobile" id="theme-navbar-toggler">
                    <div id="burger-menu" class="burger-menu">
                        <span class="custom-burger"></span>
                        <span class="custom-burger"></span>
                        <span class="custom-burger"></span>
                        <span class="custom-burger"></span>
                    </div>
                </button>
            </div>
        </div>
    </header>


    <aside class="drawer">
        <div class="wrapper-tool-kit">
            <div class="cart-container icon-container-secondary-lg">
                <?php
                $picto_cart = get_field('picto_cart', "option") ?? null;
                ?>
                <?php
                /**
                 * Sans page panier (R01) : l'icône ouvre le checkout, ou
                 * invite à choisir un produit. Sinon, URL panier WooCommerce.
                 */
                if (Checkout::cartPageIsDisabled()) {
                    $cart_url = wc_get_checkout_url();
                } else {
                    $cart_url = wc_get_cart_url();
                }
                ?>
                <a href="<?= esc_url($cart_url); ?>" class="btn" title="<?= esc_attr__('Voir le panier', 'lumiboo'); ?>">
                    <?= $picto_cart ? Base::inline_svg_from_attachment($picto_cart) : Base::inline_svg('cart.svg'); ?>
                </a>
            </div>
            <!-- account  -->
            <div class="account-container icon-container-secondary-lg">
                <?php
                $picto_account = get_field('picto_account', "option") ?? null;
                $account_url = function_exists('wc_get_page_permalink')
                    ? (string) wc_get_page_permalink('myaccount')
                    : home_url('/my-account');
                ?>
                <a href="<?= esc_url($account_url); ?>" class="btn" title="<?= esc_attr__('Se connecter', 'lumiboo'); ?>">
                    <?= $picto_account ? Base::inline_svg_from_attachment($picto_account) : Base::inline_svg('account.svg'); ?>
                </a>
            </div>

            <?php if (class_exists('TRP_Translate_Press') && shortcode_exists('language-switcher')) : ?>
                <?php echo do_shortcode('[language-switcher]'); ?>
            <?php endif; ?>
        </div>
    </aside>