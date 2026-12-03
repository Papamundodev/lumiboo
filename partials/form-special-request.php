<?php

use Theme_base\Base;
use Theme_base\Form;

defined('ABSPATH') || exit;

$config = isset($args['config']) && is_array($args['config']) ? $args['config'] : Form::getSpecialRequestConfig();
$flash  = isset($args['flash']) && is_array($args['flash']) ? $args['flash'] : Form::getSpecialRequestFlash();

$labels      = $config['labels'] ?? [];
$lumiboo_max = isset($config['lumiboo_max']) ? (int) $config['lumiboo_max'] : 9;
$values      = isset($flash['values']) && is_array($flash['values']) ? $flash['values'] : [];
$errors      = isset($flash['errors']) && is_array($flash['errors']) ? $flash['errors'] : [];

$val = static function (string $key, string $default = '') use ($values): string {
    if (! isset($values[$key]) || $values[$key] === '' || $values[$key] === 0) {
        return $default;
    }
    return (string) $values[$key];
};

$has_error = static function (string ...$keys) use ($errors): bool {
    foreach ($keys as $key) {
        if (in_array($key, $errors, true)) {
            return true;
        }
    }
    return false;
};

$aria_attrs = static function (string ...$keys) use ($has_error): string {
    if (! $has_error(...$keys)) {
        return '';
    }
    return 'aria-invalid="true" aria-describedby="sr-form-messages"';
};

$selected_lumiboo = isset($values['lumiboo_count']) && (int) $values['lumiboo_count'] >= 1
    ? (int) $values['lumiboo_count']
    : 1;

$site_key = Form::getRecaptchaSiteKey();
$redirect_url = is_singular() ? (string) get_permalink() : home_url('/');
$down_chevron = function_exists('get_field') ? get_field('down_chevron', 'option') : null;
?>

<form
    id="special-request-form"
    class="contact-form special-request-form"
    method="POST"
    action="<?= esc_url(admin_url('admin-post.php')); ?>"
    data-site-key="<?= esc_attr($site_key); ?>"
    data-recaptcha-action="special_request">

    <input type="hidden" name="action" value="special_request_form">
    <?php wp_nonce_field('special_request_form', 'sr_nonce'); ?>

    <div class="cf-row">
        <div class="form-group first-name">
            <label for="sr_first_name">
                <span><?= esc_html($labels['first_name'] ?? 'Prénom'); ?><span aria-hidden="true"> *</span></span>
                <input
                    type="text"
                    name="sr_first_name"
                    id="sr_first_name"
                    autocomplete="given-name"
                    maxlength="100"
                    value="<?= esc_attr($val('first_name')); ?>"
                    required
                    aria-required="true"
                    <?= $aria_attrs('first_name'); ?>>
            </label>
        </div>

        <div class="form-group last-name">
            <label for="sr_last_name">
                <span><?= esc_html($labels['last_name'] ?? 'Nom'); ?><span aria-hidden="true"> *</span></span>
                <input
                    type="text"
                    name="sr_last_name"
                    id="sr_last_name"
                    autocomplete="family-name"
                    maxlength="100"
                    value="<?= esc_attr($val('last_name')); ?>"
                    required
                    aria-required="true"
                    <?= $aria_attrs('last_name'); ?>>
            </label>
        </div>
    </div>

    <div class="cf-row">
        <div class="form-group company">
            <label for="sr_company">
                <span><?= esc_html($labels['company'] ?? 'Entreprise'); ?></span>
                <input
                    type="text"
                    name="sr_company"
                    id="sr_company"
                    autocomplete="organization"
                    maxlength="150"
                    value="<?= esc_attr($val('company')); ?>"
                    <?= $aria_attrs('company'); ?>>
            </label>
        </div>

        <div class="form-group email">
            <label for="sr_email">
                <span><?= esc_html($labels['email'] ?? 'Email'); ?><span aria-hidden="true"> *</span></span>
                <input
                    type="email"
                    name="sr_email"
                    id="sr_email"
                    autocomplete="email"
                    maxlength="254"
                    value="<?= esc_attr($val('email')); ?>"
                    required
                    aria-required="true"
                    <?= $aria_attrs('email'); ?>>
            </label>
        </div>
    </div>

    <div class="cf-row">
        <div class="form-group phone">
            <label for="sr_phone">
                <span><?= esc_html($labels['phone'] ?? 'Téléphone'); ?><span aria-hidden="true"> *</span></span>
                <input
                    type="tel"
                    name="sr_phone"
                    id="sr_phone"
                    autocomplete="tel"
                    inputmode="tel"
                    maxlength="20"
                    value="<?= esc_attr($val('phone')); ?>"
                    required
                    aria-required="true"
                    <?= $aria_attrs('phone'); ?>>
            </label>
        </div>

        <div class="form-group address">
            <label for="sr_address">
                <span><?= esc_html($labels['address'] ?? 'Adresse'); ?><span aria-hidden="true"> *</span></span>
                <input
                    type="text"
                    name="sr_address"
                    id="sr_address"
                    autocomplete="street-address"
                    maxlength="255"
                    value="<?= esc_attr($val('address')); ?>"
                    required
                    aria-required="true"
                    <?= $aria_attrs('address'); ?>>
            </label>
        </div>
    </div>

    <div class="form-group event-type">
        <label for="sr_event_type">
            <span><?= esc_html($labels['event_type'] ?? 'Type d\'événement'); ?><span aria-hidden="true"> *</span></span>
            <input
                type="text"
                name="sr_event_type"
                id="sr_event_type"
                maxlength="150"
                value="<?= esc_attr($val('event_type')); ?>"
                required
                aria-required="true"
                <?= $aria_attrs('event_type'); ?>>
        </label>
    </div>

    <div class="cf-row">
        <div class="form-group lumiboo-count">
            <label for="sr_lumiboo_count">
                <span><?= esc_html($labels['lumiboo_count'] ?? 'Nombre de Lumiboo souhaités'); ?><span aria-hidden="true"> *</span></span>
            </label>
            <div class="form-group dropdown">
                <select
                    name="sr_lumiboo_count"
                    id="sr_lumiboo_count"
                    required
                    aria-required="true"
                    <?= $aria_attrs('lumiboo_count'); ?>>
                    <?php for ($i = 1; $i <= $lumiboo_max; $i++) : ?>
                        <option value="<?= esc_attr((string) $i); ?>" <?= selected($selected_lumiboo, $i, false); ?>>
                            <?= esc_html((string) $i); ?>
                        </option>
                    <?php endfor; ?>
                </select>
                <div class="svg-container chevron" aria-hidden="true">
                    <?= Base::inline_svg_from_attachment($down_chevron) ?: Base::inline_svg('down-chevron.svg'); ?>
                </div>
            </div>
        </div>

        <div class="form-group days-count">
            <label for="sr_days_count">
                <span><?= esc_html($labels['days_count'] ?? 'Nombre de jours d’utilisation'); ?><span aria-hidden="true"> *</span></span>
                <input
                    type="number"
                    name="sr_days_count"
                    id="sr_days_count"
                    min="1"
                    max="365"
                    step="1"
                    inputmode="numeric"
                    value="<?= esc_attr($val('days_count')); ?>"
                    required
                    aria-required="true"
                    <?= $aria_attrs('days_count'); ?>>
            </label>
        </div>
    </div>

    <div class="cf-row">
        <div class="form-group date-from">
            <label for="sr_date_from">
                <span><?= esc_html($labels['date_from'] ?? 'Du'); ?><span aria-hidden="true"> *</span></span>
                <input
                    type="date"
                    name="sr_date_from"
                    id="sr_date_from"
                    value="<?= esc_attr($val('date_from')); ?>"
                    required
                    aria-required="true"
                    <?= $aria_attrs('date_from', 'date_range'); ?>>
            </label>
        </div>

        <div class="form-group date-to">
            <label for="sr_date_to">
                <span><?= esc_html($labels['date_to'] ?? 'Au'); ?><span aria-hidden="true"> *</span></span>
                <input
                    type="date"
                    name="sr_date_to"
                    id="sr_date_to"
                    value="<?= esc_attr($val('date_to')); ?>"
                    required
                    aria-required="true"
                    <?= $aria_attrs('date_to', 'date_range'); ?>>
            </label>
        </div>
    </div>

    <div class="form-group install-address">
        <label for="sr_install_address">
            <span><?= esc_html($labels['install_address'] ?? 'Adresse d\'installation'); ?><span aria-hidden="true"> *</span></span>
            <input
                type="text"
                name="sr_install_address"
                id="sr_install_address"
                maxlength="255"
                value="<?= esc_attr($val('install_address')); ?>"
                required
                aria-required="true"
                <?= $aria_attrs('install_address'); ?>>
        </label>
    </div>

    <div class="form-group message">
        <label for="sr_message">
            <span><?= esc_html($labels['message'] ?? 'Besoin de nous communiquer des infos ?'); ?><span aria-hidden="true"> *</span></span>
            <textarea
                name="sr_message"
                id="sr_message"
                rows="4"
                maxlength="5000"
                required
                aria-required="true"
                <?= $aria_attrs('message'); ?>><?= esc_textarea($val('message')); ?></textarea>
        </label>
    </div>

    <div style="position: absolute; left: -9999px;" aria-hidden="true">
        <label for="sr_honeypot">Ne pas remplir ce champ</label>
        <input type="text" name="sr_honeypot" id="sr_honeypot" tabindex="-1" autocomplete="off">
    </div>

    <input type="hidden" name="sr_recaptcha_token" value="" data-recaptcha-token>
    <input type="hidden" name="sr_redirect" value="<?= esc_url($redirect_url); ?>">

    <div class="button-background-primary form-submit">
        <input type="submit" name="sr_submit" value="<?= esc_attr($labels['submit'] ?? 'Envoyer'); ?>" class="btn">
        <span class="hover-bg"></span>
    </div>
</form>
