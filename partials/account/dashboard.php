<?php

/**
 * Tableau de bord « Mon espace Lumiboo ».
 *
 * Deux buckets (réservations en cours / passées), triés par date de début
 * de la réservation. Dans chaque bucket, les réservations sont groupées
 * par commande : le numéro de commande est affiché à la première
 * occurrence de cette commande, puis une carte par réservation.
 */

use Theme_base\Account;
use Theme_base\Dossier;
use Theme_base\Personalisation;

defined('ABSPATH') || exit;

$start_timestamp = static function (array $dossier): ?int {
    $event = $dossier['event_date'] ?? null;

    return $event instanceof DateTimeImmutable ? $event->getTimestamp() : null;
};

$sort_by_start = static function (array $bookings, bool $descending) use ($start_timestamp): array {
    usort($bookings, static function (array $a, array $b) use ($start_timestamp, $descending): int {
        $left  = $start_timestamp($a);
        $right = $start_timestamp($b);

        if ($left === null && $right === null) {
            return 0;
        }

        if ($left === null) {
            return 1;
        }

        if ($right === null) {
            return -1;
        }

        return $descending ? $right <=> $left : $left <=> $right;
    });

    return $bookings;
};

$group_by_order = static function (array $bookings): array {
    $groups = [];

    foreach ($bookings as $dossier) {
        $order_id = (string) ($dossier['order_id'] ?? '');

        if (! isset($groups[$order_id])) {
            $number = (string) ($dossier['reference'] ?? '');

            $groups[$order_id] = [
                'number'   => $number !== '' ? $number : $order_id,
                'invoice'  => Account::invoiceLink($dossier['order'] ?? null),
                'bookings' => [],
            ];
        }

        $groups[$order_id]['bookings'][] = $dossier;
    }

    return array_values($groups);
};

$current = [];
$past    = [];

foreach (Dossier::bookingsForCurrentUser() as $dossier) {
    if (! empty($dossier['is_past'])) {
        $past[] = $dossier;
        continue;
    }

    $current[] = $dossier;
}

$buckets = [
    'current' => $group_by_order($sort_by_start($current, false)),
    'past'    => $group_by_order($sort_by_start($past, true)),
];

$has_any = $buckets['current'] !== [] || $buckets['past'] !== [];

$order_title_tpl = Account::text('order_title', 'Commande #%s');

$order_title = static function (string $number) use ($order_title_tpl): string {
    return str_contains($order_title_tpl, '%s')
        ? str_replace('%s', $number, $order_title_tpl)
        : $order_title_tpl . ' ' . $number;
};

$lists = [
    'current' => [
        'title' => Account::text('section_current', 'Réservations en cours'),
        'empty' => Account::text('empty_current', 'Aucune réservation à venir.'),
    ],
    'past'    => [
        'title' => Account::text('section_past', 'Réservations passées'),
        'empty' => Account::text('empty_past', 'Vos événements passés apparaîtront ici.'),
    ],
];
?>

<div class="account">

    <?php Personalisation::renderNotice(); ?>

    <section class="account-orders">

        <?php if (! $has_any) : ?>
            <p class="account-empty"><?php echo esc_html(Account::text('empty_all', 'Vous n’avez pas encore de réservation.')); ?></p>
        <?php else : ?>
            <?php foreach ($lists as $context => $list) : ?>
                <div class="account-list account-list--<?php echo esc_attr($context); ?>">
                    <h3 class="account-orders-title"><?php echo esc_html($list['title']); ?></h3>

                    <?php if ($buckets[$context] === []) : ?>
                        <p class="account-empty"><?php echo esc_html($list['empty']); ?></p>
                    <?php endif; ?>

                    <div class="account-orders-container">
                        <?php foreach ($buckets[$context] as $group) : ?>
                            <div class="account-order<?php echo count($group['bookings']) > 1 ? ' account-order-multiple' : ''; ?>">
                                <ul class="account-cards">
                                    <div class="account-order-header">
                                        <h4 class="account-order-title"><?php echo esc_html($order_title($group['number'])); ?></h4>
                                        <?php if ($group['invoice'] !== []) : ?>
                                            <a class="account-order-invoice" href="<?php echo esc_url($group['invoice']['url']); ?>" <?php echo ! empty($group['invoice']['target']) ? 'target="' . esc_attr($group['invoice']['target']) . '" rel="noopener"' : ''; ?>><?php echo esc_html(Account::text('cta_invoice', 'Télécharger la facture')); ?></a>
                                        <?php endif; ?>
                                    </div>
                                    <div class="account-order-container">
                                        <?php foreach ($group['bookings'] as $dossier) : ?>
                                            <?php get_template_part('partials/account/card', null, ['dossier' => $dossier, 'context' => $context]); ?>
                                        <?php endforeach; ?>
                                    </div>
                                </ul>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

</div>