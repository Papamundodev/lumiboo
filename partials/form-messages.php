<?php

defined('ABSPATH') || exit;

$context = isset($args['context']) && is_string($args['context']) ? $args['context'] : 'contact';
$is_special_request = ($context === 'special_request');

if ($is_special_request) {
    $flash = isset($args['flash']) && is_array($args['flash']) ? $args['flash'] : [];
    $form_errors = isset($flash['errors']) && is_array($flash['errors'])
        ? array_filter(array_map('sanitize_key', $flash['errors']))
        : [];
    $form_error = isset($_GET['sr_error']) && is_string($_GET['sr_error'])
        ? sanitize_key(wp_unslash($_GET['sr_error']))
        : '';
    $form_success = isset($_GET['sr_success']);
    $success_text = isset($args['success_message']) && is_string($args['success_message']) && $args['success_message'] !== ''
        ? $args['success_message']
        : __('Votre demande a été envoyée avec succès. Nous vous répondrons bientôt.', 'lumiboo');
    $messages_id = 'sr-form-messages';
} else {
    $form_errors = [];
    if (isset($_GET['form_errors']) && is_string($_GET['form_errors'])) {
        $form_errors = array_filter(array_map('sanitize_key', explode(',', wp_unslash($_GET['form_errors']))));
    }
    $form_error = isset($_GET['form_error']) && is_string($_GET['form_error'])
        ? sanitize_key(wp_unslash($_GET['form_error']))
        : '';
    $form_success = isset($_GET['form_success']);
    $success_text = __('Votre message a été envoyé avec succès. Nous vous répondrons bientôt.', 'lumiboo');
    $messages_id = 'cf-form-messages';
}

if (empty($form_errors) && $form_error === '' && !$form_success) {
    return;
}

$error_messages_map = [
    'name'            => __('Veuillez entrer un nom valide.', 'lumiboo'),
    'first_name'      => __('Veuillez entrer un prénom valide.', 'lumiboo'),
    'last_name'       => __('Veuillez entrer un nom valide.', 'lumiboo'),
    'company'         => __('Le nom de l\'entreprise est trop long.', 'lumiboo'),
    'email'           => __('Veuillez entrer une adresse email valide.', 'lumiboo'),
    'phone'           => __('Veuillez entrer un numéro de téléphone valide.', 'lumiboo'),
    'address'         => __('Veuillez entrer une adresse valide.', 'lumiboo'),
    'event_type'            => __('Le type d\'événement est trop long.', 'lumiboo'),
    'lumiboo_premium_count' => __('Veuillez sélectionner un nombre de Lumiboo Premium valide.', 'lumiboo'),
    'premium_formula'       => __('Veuillez sélectionner une formule Premium valide.', 'lumiboo'),
    'lumiboo_nova_count'    => __('Veuillez sélectionner un nombre de Lumiboo Nova valide.', 'lumiboo'),
    'lumiboo_studio_count'  => __('Veuillez sélectionner un nombre de Lumiboo Studio valide.', 'lumiboo'),
    'days_count'            => __('Veuillez indiquer un nombre de jours valide.', 'lumiboo'),
    'date_from'             => __('Veuillez sélectionner une date de début valide.', 'lumiboo'),
    'date_to'               => __('Veuillez sélectionner une date de fin valide.', 'lumiboo'),
    'date_range'            => __('La date de fin doit être égale ou postérieure à la date de début.', 'lumiboo'),
    'delivery_address'      => __('Veuillez indiquer l\'adresse de livraison.', 'lumiboo'),
    'message'               => __('Le message est trop long.', 'lumiboo'),
];
?>

<div id="<?= esc_attr($messages_id); ?>" class="form-messages" role="<?= $form_success ? 'status' : 'alert'; ?>" aria-live="<?= $form_success ? 'polite' : 'assertive'; ?>">
    <?php if (!empty($form_errors)): ?>
        <div class="form-error form-message">
            <div class="form-message-content">
                <?php foreach ($error_messages_map as $field_key => $error_label): ?>
                    <?php if (in_array($field_key, $form_errors, true)): ?>
                        <p><?= esc_html($error_label); ?></p>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($form_error === 'security'): ?>
        <div class="form-error form-message">
            <p><?= esc_html__('Vérification de sécurité échouée. Veuillez réessayer.', 'lumiboo'); ?></p>
        </div>
    <?php elseif ($form_error === 'spam'): ?>
        <div class="form-error form-message">
            <p><?= esc_html__('Spam détecté.', 'lumiboo'); ?></p>
        </div>
    <?php elseif ($form_error === 'rate_limit'): ?>
        <div class="form-error form-message">
            <p><?= esc_html__('Trop de tentatives. Veuillez patienter quelques minutes avant de réessayer.', 'lumiboo'); ?></p>
        </div>
    <?php elseif ($form_error === 'email_failed'): ?>
        <div class="form-error form-message">
            <p><?= esc_html__('Erreur lors de l\'envoi. Veuillez réessayer plus tard.', 'lumiboo'); ?></p>
        </div>
    <?php endif; ?>

    <?php if ($form_success): ?>
        <div class="form-success form-message">
            <p><?= esc_html($success_text); ?></p>
        </div>
    <?php endif; ?>
</div>
