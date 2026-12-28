<?php

/**
 * Personalisation of one booking (spec §10.1, §10.2, personalisation wireframe).
 *
 * Own form, nonce and lock. Welcome screen / rear plate only for Studio with the option.
 * « Je ne souhaite pas… » checkboxes: see Personalisation::writeBooking().
 *
 * @var array $args {
 *     @type array $dossier   Normalisé par Theme_base\Dossier::fromBooking().
 *     @type array $templates Modèles Lumiboo (clé, label, image).
 * }
 */

use Theme_base\Account;
use Theme_base\Deadline;
use Theme_base\Family;
use Theme_base\Modal;
use Theme_base\Personalisation;
use Theme_base\Progress;

defined('ABSPATH') || exit;

$dossier   = is_array($args['dossier'] ?? null) ? $args['dossier'] : [];
$templates = is_array($args['templates'] ?? null) ? $args['templates'] : [];

$booking_id = (string) ($dossier['id'] ?? '');

if ($booking_id === '' || ! ctype_digit($booking_id)) {
    return;
}

$workflow = (string) ($dossier['workflow'] ?? '');
$locked   = ! empty($dossier['is_locked']);
$studio   = $workflow === Family::STUDIO && ! empty($dossier['has_studio_option']);

$title = Account::bookingTitle($dossier);

$event = $dossier['event_date'] ?? null;
$day = $month = $year = '';

if ($event instanceof DateTimeImmutable) {
    $timestamp = $event->getTimestamp();
    $day       = wp_date('j', $timestamp);
    $month     = wp_date('F', $timestamp);
    $year      = wp_date('Y', $timestamp);
}

$template         = (string) ($dossier['template'] ?? '');
$formats_label    = Personalisation::text('formats_link');
$formats_modal_id = $formats_label !== '' ? Modal::use('lumiboo_perso_format_modal') : '';
$help             = Personalisation::link('help_link');
$locked_link = Personalisation::link('locked_link');
$upload     = Personalisation::text('upload', 'Télécharger');
$preview    = Personalisation::image('preview_image');
$heading_id = 'lumiboo-booking-title-' . $booking_id;

$option_fields = $studio ? [
    'welcome' => [
        'title'   => Personalisation::text('field_welcome', 'Personnalise l’écran d’accueil'),
        'without' => Personalisation::text('without_welcome', 'Je ne souhaite pas personnaliser l’écran d’accueil'),
        'example' => Personalisation::image('welcome_example'),
    ],
    'rear'    => [
        'title'   => Personalisation::text('field_rear', 'Personnalise ta plaque arrière'),
        'without' => Personalisation::text('without_rear', 'Je ne souhaite pas personnaliser la plaque arrière'),
        'example' => Personalisation::image('rear_example'),
    ],
] : [];

$render_file_field = static function (string $field, array $config) use ($dossier, $booking_id, $locked, $formats_label, $formats_modal_id, $upload): void {
    $mode    = (string) ($dossier[$field . '_mode'] ?? Progress::MODE_NOT_ANSWERED);
    $file_id = (int) ($dossier[$field] ?? 0);
    $input   = 'account-' . $field . '-' . $booking_id;
?>
    <fieldset class="perso-field perso-field--<?= esc_attr($field); ?>" data-account-without-group>
        <legend class="perso-field-title"><?= esc_html($config['title']); ?></legend>

        <?php if ($formats_label !== '' && $formats_modal_id !== '') : ?>
            <button type="button" class="perso-formats-link modal-trigger" data-modal-open="<?= esc_attr($formats_modal_id); ?>" aria-haspopup="dialog" aria-controls="<?= esc_attr($formats_modal_id); ?>"><?= esc_html($formats_label); ?></button>
        <?php endif; ?>

        <div class="perso-upload" data-account-without-target <?= $mode === Progress::MODE_WITHOUT ? 'hidden' : ''; ?>>
            <?php if ($file_id > 0) : ?>
                <div class="perso-upload-current img-container">
                    <?= wp_get_attachment_image($file_id, 'medium'); ?>
                </div>
            <?php endif; ?>

            <label class="perso-upload-label" for="<?= esc_attr($input); ?>">
                <span class="button-container">
                    <span class="button-background-secondary">
                        <span class="btn"><?= esc_html($upload); ?></span>
                    </span>
                </span>
                <input id="<?= esc_attr($input); ?>" class="perso-upload-input" type="file" name="<?= esc_attr($field); ?>" accept="image/png" data-account-file>
                <span class="perso-upload-name" data-account-file-name></span>
            </label>
        </div>

        <label class="perso-without">
            <input type="checkbox" name="<?= esc_attr($field); ?>_without" value="1" data-account-without <?php checked($mode, Progress::MODE_WITHOUT); ?>>
            <?= esc_html($config['without']); ?>
        </label>
    </fieldset>
<?php
};

$logo_mode    = (string) ($dossier['logo_mode'] ?? Progress::MODE_NOT_ANSWERED);
$logo_file_id = (int) ($dossier['logo'] ?? 0);
$logo_input   = 'account-logo-' . $booking_id;
$text_mode    = (string) ($dossier['text_mode'] ?? Progress::MODE_NOT_ANSWERED);

$trp_form_language = '';

if (class_exists('TRP_Translate_Press') && ! empty($GLOBALS['TRP_LANGUAGE']) && is_string($GLOBALS['TRP_LANGUAGE'])) {
    $trp           = TRP_Translate_Press::get_trp_instance();
    $trp_converter = is_object($trp) && method_exists($trp, 'get_component') ? $trp->get_component('url_converter') : null;
    $trp_settings  = is_object($trp) && method_exists($trp, 'get_component') ? $trp->get_component('settings') : null;
    $trp_url_slugs = is_object($trp_settings) && method_exists($trp_settings, 'get_settings')
        ? ($trp_settings->get_settings()['url-slugs'] ?? [])
        : [];

    if (
        is_array($trp_url_slugs)
        && isset($trp_url_slugs[$GLOBALS['TRP_LANGUAGE']])
        && is_object($trp_converter)
        && method_exists($trp_converter, 'get_url_slug')
    ) {
        $trp_form_language = (string) $trp_converter->get_url_slug($GLOBALS['TRP_LANGUAGE']);
    }
}
?>

<div
    class="section-personalisation-booking<?= $locked ? ' is-locked' : ''; ?>"
    id="<?= esc_attr('lumiboo-booking-' . $booking_id); ?>"
    aria-labelledby="<?= esc_attr($heading_id); ?>">

    <div class="perso-booking-header">
        <h3 class="perso-booking-title" id="<?= esc_attr($heading_id); ?>"><?= esc_html($title); ?></h3>
        <?php if ($day !== '') : ?>
            <div class="perso-booking-date">
                <span class="perso-booking-day"><?= esc_html($day); ?></span>
                <span class="perso-booking-month"><?= esc_html($month); ?></span>
                <span class="perso-booking-year"><?= esc_html($year); ?></span>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($locked) : ?>
        <p class="account-perso-intro">
            <?= esc_html(! empty($dossier['locked_by_admin'])
                ? Personalisation::text('locked_admin_intro', 'Les modifications en ligne de votre personnalisation ont été désactivées par notre équipe. Pour toute demande,')
                : Personalisation::text('locked_intro', 'Les modifications sont fermées depuis J-7. Pour toute demande,')); ?>
            <?php if ($locked_link !== []) : ?>
                <a href="<?= esc_url($locked_link['url']); ?>" <?= ! empty($locked_link['target']) ? 'target="' . esc_attr($locked_link['target']) . '" rel="noopener"' : ''; ?>><?= esc_html($locked_link['title'] ?? ''); ?></a>
            <?php endif; ?>
        </p>
    <?php elseif (! Deadline::isLocked($dossier)) : ?>
        <p class="account-perso-intro">
            <?= esc_html(Personalisation::text('open_intro', "Vous pouvez modifier votre personnalisation jusqu'à 7 jours avant votre événement")); ?>
        </p>
    <?php endif; ?>

    <form
        class="account-perso-form"
        action="<?= esc_url(admin_url('admin-post.php')); ?>"
        method="post"
        enctype="multipart/form-data"
        novalidate>

        <input type="hidden" name="action" value="lumiboo_save_personalisation">
        <input type="hidden" name="booking_id" value="<?= esc_attr($booking_id); ?>">
        <?php if ($trp_form_language !== '') : ?>
            <input type="hidden" name="trp-form-language" value="<?= esc_attr($trp_form_language); ?>">
        <?php endif; ?>
        <?php wp_nonce_field('lumiboo_perso_booking_' . $booking_id); ?>

        <fieldset class="account-unit" <?php disabled($locked); ?>>

            <div class="perso-main">
                <div class="perso-fields">

                    <div class="perso-fields-top">

                        <fieldset class="perso-field perso-field--template">
                            <h4 class="section-title"><?= esc_html(Personalisation::text('field_template', 'Choisis ton template')); ?></h4>
                            <div class="account-templates">
                                <?php foreach ($templates as $item) : ?>
                                    <?php
                                    $key   = (string) ($item['key'] ?? '');
                                    $label = (string) ($item['label'] ?? $key);
                                    $image = (int) ($item['image'] ?? 0);

                                    if ($key === '') {
                                        continue;
                                    }
                                    ?>
                                    <label class="account-template reveal-item">
                                        <input type="radio" name="template" value="<?= esc_attr($key); ?>" <?php checked($template, $key); ?>>
                                        <?php if ($image > 0) : ?>
                                            <div class="img-container"><?= wp_get_attachment_image($image, 'template-thumbnail', false, ['alt' => $label]) ?: wp_get_attachment_image($image, 'full', false, ['alt' => $label]); ?></div>
                                        <?php endif; ?>
                                        <span class="account-template-label"><?= esc_html($label); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>

                        <?php if ($preview > 0) : ?>
                            <div class="perso-preview img-container reveal-item">
                                <?= wp_get_attachment_image($preview, 'template-preview') ?: wp_get_attachment_image($preview, 'full'); ?>
                            </div>
                        <?php endif; ?>

                    </div>

                    <div class="perso-custom-bottom">

                        <div class="perso-logo-box" data-account-without-group>
                            <div class="section-header">
                                <h4 class="section-title"><?= esc_html(Personalisation::text('field_logo', 'Insère ton logo')); ?></h4>

                                <?php if ($formats_label !== '' && $formats_modal_id !== '') : ?>
                                    <button type="button" class="perso-logo-formats modal-trigger" data-modal-open="<?= esc_attr($formats_modal_id); ?>" aria-haspopup="dialog" aria-controls="<?= esc_attr($formats_modal_id); ?>"><?= esc_html($formats_label); ?></button>
                                <?php endif; ?>
                            </div>

                            <div class="section-content">

                                <div class="perso-upload" data-account-without-target <?= $logo_mode === Progress::MODE_WITHOUT ? 'hidden' : ''; ?>>
                                    <?php if ($logo_file_id > 0) : ?>
                                        <div class="perso-upload-current img-container">
                                            <?= wp_get_attachment_image($logo_file_id, 'medium'); ?>
                                        </div>
                                    <?php endif; ?>

                                    <label class="perso-upload-label" for="<?= esc_attr($logo_input); ?>">
                                        <span class="button-container">
                                            <span class="button-background-secondary">
                                                <span class="btn"><?= esc_html($upload); ?></span>
                                            </span>
                                        </span>
                                        <input id="<?= esc_attr($logo_input); ?>" class="perso-upload-input" type="file" name="logo" accept="image/png" data-account-file>
                                        <span class="perso-upload-name" data-account-file-name></span>
                                    </label>
                                </div>

                                <label class="perso-without">
                                    <input type="checkbox" name="logo_without" value="1" data-account-without <?php checked($logo_mode, Progress::MODE_WITHOUT); ?>>
                                    <?= esc_html(Personalisation::text('without_logo', 'Je ne souhaite pas insérer de logo')); ?>
                                </label>

                            </div>
                        </div>

                        <div class="perso-text-box" data-account-without-group>
                            <div class="section-header">
                                <h4 class="section-title"><?= esc_html(Personalisation::text('field_text', 'Ajoute ton texte')); ?></h4>
                            </div>
                            <div class="section-content">

                                <div class="perso-text" data-account-without-target <?= $text_mode === Progress::MODE_WITHOUT ? 'hidden' : ''; ?>>
                                    <input
                                        type="text"
                                        name="text"
                                        value="<?= esc_attr((string) ($dossier['text'] ?? '')); ?>"
                                        placeholder="<?= esc_attr(Personalisation::text('text_placeholder', 'Texte personnalisé')); ?>"
                                        aria-label="<?= esc_attr(Personalisation::text('field_text', 'Ajoute ton texte')); ?>"
                                        maxlength="<?= (int) Personalisation::TEXT_MAX; ?>">
                                </div>

                                <label class="perso-without">
                                    <input type="checkbox" name="text_without" value="1" data-account-without <?php checked($text_mode, Progress::MODE_WITHOUT); ?>>
                                    <?= esc_html(Personalisation::text('without_text', 'Je ne souhaite pas insérer de texte')); ?>
                                </label>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <?php if ($option_fields !== []) : ?>
                <div class="perso-option">
                    <h4 class="perso-option-title"><?= esc_html(Personalisation::text('option_title', 'Option entreprise')); ?></h4>

                    <?php foreach ($option_fields as $field => $config) : ?>
                        <div class="perso-option-row">
                            <?php if ((int) $config['example'] > 0) : ?>
                                <div class="perso-option-example img-container">
                                    <?= wp_get_attachment_image((int) $config['example'], 'template-preview') ?: wp_get_attachment_image((int) $config['example'], 'full'); ?>
                                </div>
                            <?php endif; ?>
                            <?php $render_file_field($field, $config); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </fieldset>

        <div class="perso-actions">
            <?php if (! $locked) : ?>
                <div class="button-container">
                    <div class="button-background-primary">
                        <button type="submit" class="btn"><?= esc_html(Personalisation::text('save', 'Valider ma personnalisation')); ?></button>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($help !== []) : ?>
                <a class="perso-help-link" href="<?= esc_url($help['url']); ?>" <?= ! empty($help['target']) ? 'target="' . esc_attr($help['target']) . '" rel="noopener"' : ''; ?>><?= esc_html($help['title'] ?? ''); ?></a>
            <?php endif; ?>
        </div>

    </form>

</div>