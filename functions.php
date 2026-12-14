<?php

use Theme_base\Account;
use Theme_base\Base;
use Theme_base\BookingChangeLog;
use Theme_base\Checkout;
use Theme_base\Delivery;
use Theme_base\Family;
use Theme_base\Form;
use Theme_base\Impressions;
use Theme_base\Modal;
use Theme_base\OrderBookings;
use Theme_base\Personalisation;
use Theme_base\Search;
use Theme_base\Studio;
use Theme_base\WapoAddons;
use Theme_base\Woocommerce;

/**
 * Theme constants — change THEME_HANDLE once when cloning this theme for a new site.
 */
define('THEME_HANDLE', 'lumiboo');
define('THEME_VERSION', '0.1.0');
define('THEME_PATH', get_template_directory());
define('THEME_URI', get_template_directory_uri());
define('THEME_HMR_HOST', 'http://localhost:5173');
define('THEME_ASSETS_PATH', THEME_PATH . '/dist');
define('THEME_ASSETS_URI', THEME_URI . '/dist');
define('THEME_RESOURCES_URI', THEME_URI . '/resources');

/**
 * Initialize Vite asset handling
 */
require_once get_template_directory() . '/vendor/autoload.php';

$vite = new \Theme_base\Vite(
    THEME_HMR_HOST,
    THEME_ASSETS_PATH,
    THEME_ASSETS_URI,
    THEME_VERSION,
    THEME_HANDLE
);
$vite->enqueue();

$base = new Base('theme_base', 'theme_base');
$base->themeSupports();
$base->registerOptionsPages();
$base->registerMenus();
$base->allowSVGUploads();
$base->addSVGSupport();
$base->enableSvgInAcfImageFields();
$base->link_category_to_product();
$base->change_breadcrumb_delimiter();
$base->sidebar_widgets_trustindex_init();
$base->sidebar_widgets_trustindex_product_premium_init();
$base->sidebar_widgets_trustindex_product_studio_init();


// NOTE: ne pas nommer cette variable `$woocommerce` — c'est le nom de la
// globale WP utilisée par WooCommerce (et par YITH, cf. plugin-fw/includes/
// class-yit-assets.php ~L225 : `$woocommerce->plugin_url()`). L'écraser
// provoque un fatal error côté admin.
$theme_wc = new Woocommerce();
$theme_wc->loadWooCommerceStylesOnlyWhenNeeded();
$theme_wc->loadWcBlocksCssOnlyWhenNeeded();
$theme_wc->dequeueShopAssetsOnContentPages();
$theme_wc->deferOrderAttributionOnNonCheckout();
$theme_wc->dequeueDashiconsForVisitors();
$theme_wc->fixExpressCheckoutOnClassicCheckout();
$theme_wc->fixPpcpRecaptchaOnClassicCheckout();
$theme_wc->setLoopShopPerPage(9);
$theme_wc->setProductHeroImageSize();
$theme_wc->registerProductColors();

// Menu Mon compte : menu natif WooCommerce, un filtre par entrée masquée.
// Commenter une ligne pour réafficher l'entrée.
$theme_wc->hideAccountMenuBookings();
$theme_wc->hideAccountMenuPaymentMethods();
$theme_wc->hideAccountMenuDownloads();
$theme_wc->orderAccountMenu(['dashboard', 'orders', 'edit-account', 'edit-address']);

/**
 * Parcours de réservation : facturation seule au checkout.
 *
 * Les champs du checkout sont pilotés depuis YITH Checkout Manager ; la
 * disposition du wireframe est en CSS. Aucun template WooCommerce n'est
 * surchargé pour cet écran.
 */
$checkout = new Checkout();
$checkout->register();
$checkout->moveCouponIntoOrderReview();

// Compte client auto-créé au checkout (chunk 4) : registration required
// + mot de passe généré, mail natif « Nouveau compte » avec lien de
// définition, filet de sécurité `ensureCustomerAccount` en priorité 10
// avant Studio/Impressions, carte Lumiboo sur la page de remerciement.
Account::register();
Personalisation::register();
Delivery::register();

$enable_cart = function_exists('get_field') && (bool) get_field('enable_cart', 'option');
if (! $enable_cart) {
    // Une machine par commande (G02) : quantité 1, un ajout remplace le précédent.
    $checkout->enforceSingleProductPerOrder();
    // Parcours sans page panier (R01) : add-to-cart → checkout, /cart/ fermée.
    $checkout->disableCartPage();
}

// IDs des add-ons YITH lus par le thème (Lumiboo → Réglages) : validation
// à l'enregistrement et avertissement admin si un ID ne correspond plus.
WapoAddons::register();

// Fige l'option Studio (+150 CHF) sur la réservation à sa création YITH
// (checkout et back-office). Contexte ACF : yith_booking_{id}.
Studio::register();
// Studio::enableReport();

// Fige le choix d'impressions Premium (400 / 800 / illimité) sur la
// réservation Premium à sa création. Sans add-on, l'ACF n'est pas écrit.
Impressions::register();

// Note privée sur la commande quand `lumiboo_prints` ou `lumiboo_has_studio_option`
// change. Aucun impact financier : les frais se saisissent à la main dans WooCommerce.
BookingChangeLog::register();

// Contexte ACF `yith_booking_{id}` → post de la réservation.
// La localisation Premium / Studio est la règle native `post_taxonomy`.
Family::register();

// Métabox admin « Lumiboo — Réservations » sur la commande (HPOS + hérité).
// Liste chaque booking YITH lié : titre, dates, produit, ressource +
// formulaire ACF inline via `acf_form()` ciblant `yith_booking_{id}`. Le
// toggle `lumiboo_locked_by_admin` est remonté en tête. Aucune persistance
// custom : l'écriture passe par `acf_form_head()` sur `admin_init`
// priorité 1. Voir `classes/OrderBookings.php` pour le détail du contour
// « form-in-scope » (`<template>` + JS de déplacement).
OrderBookings::register();
Form::register();
Modal::register();

// Recherche : produits masqués (visibilité « exclude-from-search ») et produit YITH technique exclus.
Search::register();

/**
 * FAQ — fournie par le mu-plugin `faq` (mu-plugins/faq/).
 *
 * Le plugin est autonome : CPT `faq`, taxonomie `faq_category`, groupe de
 * champs ACF, JS/CSS et rendu. Le thème appelle uniquement
 * `do_action('theme_faq_render')` dans footer.php pour choisir l'emplacement.
 *
 * Filtres disponibles : faq_plugin_post_type_args, faq_plugin_taxonomy_args,
 * faq_plugin_taxonomy_objects, faq_plugin_should_render,
 * faq_plugin_query_args, faq_plugin_section_title.
 */


/**
 * Odometer — fournie par le mu-plugin `odometer` (mu-plugins/odometer/).
 *
 * Le plugin est autonome : répéteur ACF `section_chiffres`, librairie odometer
 * embarquée, JS/CSS et rendu. Le thème appelle uniquement
 * `do_action('theme_odometer_render')` dans front-page.php pour choisir
 * l'emplacement.
 *
 * L'enregistrement du groupe ACF est commenté dans odometer/odometer.php
 * (groupe déjà importé en base sur ce site) — à décommenter sur un nouveau
 * site, comme pour la FAQ.
 *
 * Filtres disponibles : odometer_plugin_should_render,
 * odometer_plugin_field_name, odometer_plugin_items.
 */



// Fiche produit bookable : deux blocs WYSIWYG ACF (booking_intro + option_description)
// autour des add-ons YITH Booking / WAPO. Voir Woocommerce::renderBookingProductAcfBlocks().
$theme_wc->renderBookingProductAcfBlocks();
