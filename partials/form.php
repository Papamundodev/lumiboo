<?php

use Theme_base\Base;

$preserved_name = isset($_GET['cf_name'])
    ? sanitize_text_field(wp_unslash($_GET['cf_name']))
    : '';

$preserved_email = isset($_GET['cf_email'])
    ? sanitize_email(wp_unslash($_GET['cf_email']))
    : '';

$preserved_phone = isset($_GET['cf_phone'])
    ? sanitize_text_field(wp_unslash($_GET['cf_phone']))
    : '';

$preserved_message = isset($_GET['cf_message'])
    ? sanitize_textarea_field(wp_unslash($_GET['cf_message']))
    : '';

$preserved_event_type = isset($_GET['cf_event_type'])
    ? (int) $_GET['cf_event_type']
    : 0;

$preserved_client_type = isset($_GET['cf_client_type'])
    ? sanitize_text_field(wp_unslash($_GET['cf_client_type']))
    : '';

$lp_pages = get_field('form_lp_pages', 'option') ?: [];
$client_type_labels = get_field('cf_client_type', 'option') ?: [];
$particulier_label = $client_type_labels['particulier'] ?? 'Particulier';
$entreprise_label  = $client_type_labels['entreprise']  ?? 'Entreprise';

$current_page_id = is_page() ? (int) get_queried_object_id() : 0;
$selected_event_type = $preserved_event_type ?: $current_page_id;

$home_parts = wp_parse_url(home_url('/'));
$redirect_origin = ($home_parts['scheme'] ?? 'http') . '://' . ($home_parts['host'] ?? '');
if (! empty($home_parts['port'])) {
    $redirect_origin .= ':' . $home_parts['port'];
}
$redirect_url = $redirect_origin . add_query_arg(null, null);

$down_chevron = get_field('down_chevron', 'option') ?? null;
?>

<form
    id="custom-contact-form"
    class="contact-form"
    method="POST"
    action="<?= esc_url(admin_url('admin-post.php')); ?>">

    <input type="hidden" name="action" value="custom_contact_form">
    <?php wp_nonce_field('custom_contact_form', 'cf_nonce'); ?>

    <div class="form-group client-type" role="radiogroup" aria-label="<?= esc_attr__('Type de client', 'lumiboo'); ?>">
        <label>
            <input type="radio" name="cf_client_type" value="particulier" <?= checked($preserved_client_type, 'particulier', false); ?>>
            <span><?= esc_html($particulier_label); ?></span>
        </label>
        <label>
            <input type="radio" name="cf_client_type" value="entreprise" <?= checked($preserved_client_type, 'entreprise', false); ?>>
            <span><?= esc_html($entreprise_label); ?></span>
        </label>
    </div>

    <div class="cf-row">
        <?php if (!empty($lp_pages)): ?>
            <div class="form-group dropdown">
                <label for="cf_event_type">
                    <span class="visually-hidden"><?= esc_html__('Type d\'événement', 'lumiboo'); ?></span>
                    <select name="cf_event_type" id="cf_event_type">
                        <option value="" <?= $selected_event_type ? '' : 'selected'; ?>>
                            <?= esc_html__('Type d\'événement', 'lumiboo'); ?>
                        </option>
                        <?php foreach ($lp_pages as $page):
                            $page_id = $page instanceof WP_Post ? (int) $page->ID : (int) ($page['ID'] ?? 0);
                            if ($page_id <= 0) {
                                continue;
                            }
                            $label = get_field('lp_form_title', $page_id);
                            if (!is_string($label) || $label === '') {
                                $label = get_the_title($page_id);
                            }
                            $selected = ($selected_event_type === $page_id) ? 'selected' : '';
                        ?>
                            <option value="<?= esc_attr($page_id); ?>" <?= $selected; ?>>
                                <?= esc_html($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="svg-container chevron">
                        <?= Base::inline_svg_from_attachment($down_chevron) ?? Base::inline_svg('down-chevron.svg'); ?>
                    </div>
                </label>
            </div>
        <?php endif; ?>
        <div class="form-group phone">
            <label for="cf_phone">
                <span class="visually-hidden"><?= esc_html__('Téléphone', 'lumiboo'); ?></span>
                <input type="tel" name="cf_phone" id="cf_phone" placeholder="<?= esc_attr__('Téléphone', 'lumiboo'); ?>" value="<?= esc_attr($preserved_phone); ?>" required>
            </label>
        </div>
    </div>

    <div class="cf-row">
        <div class="form-group name">
            <label for="cf_name">
                <span class="visually-hidden"><?= esc_html__('Nom ou nom de l\'entreprise', 'lumiboo'); ?></span>
                <input type="text" name="cf_name" id="cf_name" placeholder="<?= esc_attr__('Nom ou nom de l\'entreprise', 'lumiboo'); ?>" value="<?= esc_attr($preserved_name); ?>" required>
            </label>
        </div>
        <div class="form-group email">
            <label for="cf_email">
                <span class="visually-hidden"><?= esc_html__('Mail', 'lumiboo'); ?></span>
                <input type="email" name="cf_email" id="cf_email" placeholder="<?= esc_attr__('Mail', 'lumiboo'); ?>" value="<?= esc_attr($preserved_email); ?>" required>
            </label>
        </div>
    </div>
    <div class="form-group message">
        <label for="cf_message">
            <span class="visually-hidden"><?= esc_html__('Message', 'lumiboo'); ?></span>
            <textarea name="cf_message" id="cf_message" placeholder="<?= esc_attr__('Message', 'lumiboo'); ?>" required><?= esc_textarea($preserved_message); ?></textarea>
        </label>
    </div>

    <div style="position: absolute; left: -9999px;" aria-hidden="true">
        <input type="text" name="cf_honeypot" id="cf_honeypot" tabindex="-1" autocomplete="off">
    </div>

    <input type="hidden" name="cf_redirect" value="<?= esc_url($redirect_url); ?>">

    <div class="form-actions">
        <?php if (function_exists('cfturnstile_field_show')) : ?>
            <?php cfturnstile_field_show('', '', 'contact', '-contact-' . wp_rand()); ?>
        <?php endif; ?>

        <div class="button-background-primary form-submit">
            <input type="submit" name="cf_submit" value="<?= esc_attr__('Envoyer', 'lumiboo'); ?>" class="btn">
            <span class="hover-bg"></span>
        </div>
    </div>
</form>