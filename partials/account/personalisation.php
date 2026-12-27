<?php

/**
 * « Personnalise ton Lumiboo ! » on the native order page, above the order details.
 *
 * One block per booking of the order, by event date. Each block has its own form.
 *
 * @var array $args {
 *     @type array $bookings Dossiers per-booking de la commande courante.
 * }
 */

use Theme_base\Personalisation;

defined('ABSPATH') || exit;

$bookings = is_array($args['bookings'] ?? null) ? $args['bookings'] : [];

if ($bookings === []) {
    return;
}

usort($bookings, static function (array $a, array $b): int {
    $left  = $a['event_date'] ?? null;
    $right = $b['event_date'] ?? null;
    $left  = $left instanceof DateTimeImmutable ? $left->getTimestamp() : PHP_INT_MAX;
    $right = $right instanceof DateTimeImmutable ? $right->getTimestamp() : PHP_INT_MAX;

    return $left <=> $right;
});
?>

<section class="section-personalisation" aria-labelledby="section-personalisation-title">

    <a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? (string) wc_get_page_permalink('myaccount') : home_url('/my-account')); ?>">
        <?php esc_html_e('Retour à la liste des réservations', 'lumiboo'); ?>
    </a>

    <div class="section-header">
        <h2 id="section-personalisation-title" class="section-title"><?= esc_html(Personalisation::text('title', 'Personnalise ton Lumiboo !')); ?></h2>
    </div>

    <?php Personalisation::renderNotice(); ?>

    <?php foreach ($bookings as $dossier) : ?>
        <?php
        get_template_part('partials/account/perso-booking', null, [
            'dossier'   => $dossier,
            'templates' => Personalisation::templates(),
        ]);
        ?>
    <?php endforeach; ?>
</section>