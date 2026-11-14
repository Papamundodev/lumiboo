<?php

/**
 * Actions of a past booking card (spec §9.2, §12).
 *
 * Each button / link shows only when its target exists.
 *
 * @var array $args {
 *     @type array $dossier Normalisé par Theme_base\Dossier::fromBooking().
 * }
 */

use Theme_base\Account;

defined('ABSPATH') || exit;

$dossier = is_array($args['dossier'] ?? null) ? $args['dossier'] : [];

$link_field = static function (string $name): array {
    $value = function_exists('get_field') ? get_field($name, 'option') : null;

    return is_array($value) && ! empty($value['url']) ? $value : [];
};

$gallery = (string) ($dossier['gallery_url'] ?? '');
$prints  = $link_field('lumiboo_account_prints_link');
$review  = $link_field('lumiboo_account_google_review');

$buttons = [];

if ($gallery !== '') {
    $buttons[] = [
        'style'  => 'primary',
        'url'    => $gallery,
        'label'  => Account::text('cta_gallery', 'Galerie photos'),
        'target' => '_blank',
    ];
}

if ($prints !== []) {
    $buttons[] = [
        'style'  => 'secondary',
        'url'    => $prints['url'],
        'label'  => (string) ($prints['title'] ?? ''),
        'target' => (string) ($prints['target'] ?? ''),
    ];
}

if ($review !== []) {
    $buttons[] = [
        'style'  => 'secondary',
        'url'    => $review['url'],
        'label'  => Account::text('cta_review', 'Laisser un avis'),
        'target' => (string) ($review['target'] ?? ''),
    ];
}

$links = array_filter([
    'emails' => Account::bookingLink($dossier, 'emails'),
    'report' => Account::bookingLink($dossier, 'report'),
]);

$link_labels = [
    'emails' => Account::text('cta_emails', 'Télécharger les emails collectés'),
    'report' => Account::text('cta_report', 'Rapport statistiques'),
];

if ($buttons === [] && $links === []) {
    return;
}
?>

<div class="account-card-actions account-card-actions--past">
    <?php if ($buttons !== []) : ?>
        <div class="account-card-buttons">
            <?php foreach ($buttons as $button) : ?>
                <div class="button-container">
                    <div class="button-background-<?= esc_attr($button['style']); ?>">
                        <a href="<?= esc_url($button['url']); ?>" class="btn" <?= $button['target'] !== '' ? 'target="' . esc_attr($button['target']) . '" rel="noopener"' : ''; ?>><?= esc_html($button['label']); ?></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($links !== []) : ?>
        <div class="account-card-links">
            <?php foreach ($links as $type => $link) : ?>
                <a class="account-card-link account-card-link--<?= esc_attr($type); ?>" href="<?= esc_url($link['url']); ?>" <?= ! empty($link['target']) ? 'target="' . esc_attr($link['target']) . '" rel="noopener"' : ''; ?>><?= esc_html($link_labels[$type]); ?></a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
