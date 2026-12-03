<?php

/**
 * Hero shared by every account page: counters + Google review button.
 *
 * @var array $args {
 *     @type array{done: int, pending: int} $counters
 *     @type array|null                     $review ACF link (url, title, target)
 * }
 */

use Theme_base\Account;

defined('ABSPATH') || exit;

$counters = is_array($args['counters'] ?? null) ? $args['counters'] : ['done' => 0, 'pending' => 0];
$review   = is_array($args['review'] ?? null) ? $args['review'] : [];
$section = get_field('section_account_hero', 'option');

$items = [
    [
        'numbers' => (string) (int) ($counters['done'] ?? 0),
        'text'    => Account::text('counter_done', 'Événements réalisés avec Lumiboo'),
    ],
    [
        'numbers' => (string) (int) ($counters['pending'] ?? 0),
        'text'    => Account::text('counter_pending', 'Personnalisations en attente'),
    ],
];
?>

<section class="section-account-hero">
    <div class="container">
        <div class="section-header">
            <h2 id="section-account-hero-title" class=" section-title  "><?= strip_tags($section['title'], '<strong>'); ?></h2>
            <?php if (!empty($section['description'])) : ?>
                <div class="content-wysiwyg">
                    <?= wpautop($section['description']); ?>
                </div>
            <?php endif; ?>
            <div class="chiffres-wrapper">
                <?php do_action('theme_odometer_account_render', $items); ?>
            </div>
        </div>
        <?php if (! empty($review['url'])) : ?>
            <div class="button-container">
                <div class="button-background-primary">
                    <a href="<?= esc_url($review['url']); ?>" class="btn" <?= ! empty($review['target']) ? 'target="' . esc_attr($review['target']) . '" rel="noopener"' : ''; ?>><?= esc_html($review['title'] ?? ''); ?></a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>