<?php

/**
 * Carte d'une réservation Lumiboo.
 *
 * Une carte = un booking. Pas cliquable : seul le CTA est un lien
 * (la facture est au niveau de la commande, dashboard.php).
 * Ancre `lumiboo-booking-{id}` pour le retour après save.
 *
 * @var array $args {
 *     @type array  $dossier Normalisé par Theme_base\Dossier::fromBooking().
 *     @type string $context 'current' ou 'past'.
 * }
 */

use Theme_base\Account;
use Theme_base\Deadline;
use Theme_base\Delivery;
use Theme_base\Family;
use Theme_base\Personalisation;

defined('ABSPATH') || exit;

$dossier = $args['dossier'] ?? null;
$context = $args['context'] ?? 'current';

if (! is_array($dossier)) {
    return;
}

$booking_id = (string) ($dossier['id'] ?? '');
$workflow   = (string) ($dossier['workflow'] ?? '');

$title = Account::bookingTitle($dossier);

$order_id = (string) ($dossier['order_id'] ?? '');
$number   = (string) ($dossier['reference'] ?? '');
$number   = $number !== '' ? $number : $order_id;

$order_title_tpl = Account::text('order_title', 'Commande #%s');
$order_title     = str_contains($order_title_tpl, '%s')
    ? str_replace('%s', $number, $order_title_tpl)
    : $order_title_tpl . ' ' . $number;

$event = $dossier['event_date'] ?? null;
$day = $month = $year = '';

if ($event instanceof DateTimeImmutable) {
    $timestamp = $event->getTimestamp();
    $day       = wp_date('j', $timestamp);
    $month     = wp_date('F', $timestamp);
    $year      = wp_date('Y', $timestamp);
}

$shipping      = Account::shippingLabel($dossier);
$shipping_mode = (string) ($dossier['shipping_mode'] ?? '');
$location      = (string) ($dossier['location'] ?? '');
$locked        = ! empty($dossier['is_locked']);
$base_url      = Personalisation::viewOrderUrl($dossier);
$url           = $base_url;

if ($url !== '' && $booking_id !== '' && ctype_digit($booking_id)) {
    $url .= '#lumiboo-booking-' . $booking_id;
}

$can_edit_shipping = ($shipping_mode === Delivery::DELIVERY || $shipping_mode === Delivery::DHL)
    && ($dossier['order'] ?? null) instanceof WC_Order
    && ! empty(Delivery::orderState($dossier['order'])['editable']);

$card_class = 'account-card reveal-item account-card--' . sanitize_html_class($context);
if ($locked) {
    $card_class .= ' is-locked';
}

$card_id = ($booking_id !== '' && ctype_digit($booking_id))
    ? 'lumiboo-booking-' . $booking_id
    : '';
?>

<li<?php echo $card_id !== '' ? ' id="' . esc_attr($card_id) . '"' : ''; ?> class="account-card-item">

    <div class="<?php echo esc_attr($card_class); ?>">

        <div class="account-card-header">
            <h4 class="account-order-title"><?php echo esc_html($order_title); ?></h4>
            <?php if ($day !== '') : ?>
                <div class="perso-booking-date">
                    <span class="perso-booking-day"><?= esc_html($day); ?></span>
                    <span class="perso-booking-month"><?= esc_html($month); ?></span>
                    <span class="perso-booking-year"><?= esc_html($year); ?></span>
                </div>
            <?php endif; ?>
        </div>

        <h5 class="account-card-title"><?php echo esc_html($title); ?></h5>

        <div class="account-card-meta">
            <?php if ($shipping !== '') : ?>
                <div class="account-card-row">
                    <dt><?php echo esc_html(Account::text('label_shipping', 'Mode de retrait')); ?></dt>
                    <dd><?php echo esc_html($shipping); ?></dd>
                </div>
            <?php endif; ?>

            <?php if ($location !== '') : ?>
                <div class="account-card-row">
                    <dt><?php echo esc_html(Account::text('label_location', 'Adresse de livraison')); ?></dt>
                    <dd><?php echo esc_html($location); ?></dd>
                </div>
            <?php endif; ?>

            <?php if ($workflow === Family::STUDIO) : ?>
                <div class="account-card-row">
                    <dt><?php echo esc_html(Account::text('label_options', 'Options')); ?></dt>
                    <dd>
                        <?php
                        echo esc_html(
                            ! empty($dossier['has_studio_option'])
                                ? Account::text('option_studio', 'Entreprise')
                                : Account::text('label_no_option', 'Sans option')
                        );
                        ?>
                    </dd>
                </div>
            <?php endif; ?>
        </div>

        <?php if (! empty($dossier['is_past'])) : ?>

            <?php get_template_part('partials/account/card-past', null, ['dossier' => $dossier]); ?>

        <?php else : ?>

            <?php get_template_part('partials/account/progress', null, ['dossier' => $dossier]); ?>

            <?php if ($url !== '') : ?>
                <?php
                $cta_label = $locked
                    ? Account::text('cta_personalise_locked', 'Voir ma personnalisation')
                    : Account::text('cta_personalise', 'Personnaliser ma commande');
                if ($locked) {
                    $cta_note = Account::text('msg_locked', 'Modifications fermées — contactez notre service client.');
                } elseif (! empty($dossier['reopened']) && Deadline::isLocked($dossier)) {
                    $cta_note = Account::text('msg_reopened', 'Modifications rouvertes par Lumiboo.');
                } else {
                    $cta_note = Personalisation::deadlineNote($dossier);
                }
                ?>
                <div class="account-card-actions">
                    <div class="button-container">
                        <div class="button-background-primary">
                            <a href="<?php echo esc_url($url); ?>" class="btn"><?php echo esc_html($cta_label); ?></a>
                        </div>
                    </div>
                    <?php if ($can_edit_shipping) : ?>
                        <div class="button-background-secondary lumiboo-quote-btn">
                            <a href="<?php echo esc_url($base_url . '#lumiboo-shipping-title'); ?>" class="btn"><?php echo esc_html(Personalisation::text('cta_shipping', "Changer l'adresse de livraison")); ?></a>
                        </div>
                    <?php endif; ?>
                    <?php if ($cta_note !== '') : ?>
                        <p class="account-card-note"><?php echo esc_html($cta_note); ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        <?php endif; ?>

    </div>
    </li>