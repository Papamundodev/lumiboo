<?php

/**
 * Barre de progression agrégée d'un dossier (chunk 6).
 *
 * Stepper vertical par réservation. Les étapes viennent de `Progress::ofBooking()`
 * (template, logo, texte, et welcome/rear si Studio avec option), ordonnées des tâches
 * validées vers les tâches à faire, suivies du segment final « Personnalisation complétée ».
 * Les libellés viennent de `Personalisation::progressLabels()`, pas du moteur.
 *
 * @var array $args {
 *     @type array $dossier Normalisé par Theme_base\Dossier.
 * }
 */

use Theme_base\Account;
use Theme_base\Personalisation;
use Theme_base\Progress;

defined('ABSPATH') || exit;

$dossier = $args['dossier'] ?? null;

if (! is_array($dossier)) {
    return;
}

$progress   = Progress::ofBooking($dossier);
$labels     = Personalisation::progressLabels();
$done_steps = [];
$todo_steps = [];

foreach ((array) ($progress['steps'] ?? []) as $key => $is_done) {
    $key = (string) $key;

    if ($key === '') {
        continue;
    }

    $step = [
        'key'   => $key,
        'done'  => (bool) $is_done,
        'label' => $labels[$key] ?? $key,
    ];

    if ($step['done']) {
        $done_steps[] = $step;
    } else {
        $todo_steps[] = $step;
    }
}

$steps   = array_merge($done_steps, $todo_steps);
$steps[] = [
    'key'   => 'complete',
    'done'  => ! empty($progress['complete']),
    'label' => $labels['complete'] ?? 'Personnalisation complétée',
];

$last_index = count($steps) - 1;
?>

<div
    class="account-progress"
    data-account-progress
    role="group"
    aria-label="<?php echo esc_attr($labels['complete'] ?? ''); ?>">
    <ol class="account-progress-steps">
        <?php foreach ($steps as $index => $step) :
            $is_last      = $index === $last_index;
            $next_is_done = ! $is_last && ! empty($steps[$index + 1]['done']);
            $line_done    = $step['done'] && $next_is_done;

            $step_classes = ['account-progress-step'];
            if ($step['done']) {
                $step_classes[] = 'is-done';
            }
            if ($line_done) {
                $step_classes[] = 'is-line-done';
            }
        ?>
            <li class="<?php echo esc_attr(implode(' ', $step_classes)); ?>" style="--i: <?php echo (int) $index; ?>;">
                <span class="account-progress-indicator" aria-hidden="true">
                    <span class="account-progress-check"></span>
                </span>
                <span class="account-progress-label"><?php echo esc_html($step['label']); ?></span>
                <?php if (! $is_last) : ?>
                    <span class="account-progress-line" aria-hidden="true"></span>
                <?php endif; ?>
                <span class="screen-reader-text">
                    <?php echo esc_html($step['done'] ? Account::text('progress_done', 'Complété') : Account::text('progress_todo', 'À compléter')); ?>
                </span>
            </li>
        <?php endforeach; ?>
    </ol>
</div>
