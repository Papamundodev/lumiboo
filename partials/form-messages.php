<?php

$form_errors = [];
if (isset($_GET['form_errors'])) {
    $form_errors = array_filter(array_map('sanitize_key', explode(',', (string) $_GET['form_errors'])));
}
$form_error = isset($_GET['form_error']) ? sanitize_key(wp_unslash($_GET['form_error'])) : '';
$form_success = isset($_GET['form_success']);

if (empty($form_errors) && !$form_error && !$form_success) {
    return;
}
?>

<div class="form-messages" role="<?= $form_success ? 'status' : 'alert'; ?>">
    <?php if (!empty($form_errors)): ?>
        <div class="form-error">
            <div class="form-message-content">
                <?php if (in_array('name', $form_errors, true)): ?>
                    <p><?= esc_html__('Veuillez entrer un nom valide.', 'theme_base'); ?></p>
                <?php endif; ?>
                <?php if (in_array('email', $form_errors, true)): ?>
                    <p><?= esc_html__('Veuillez entrer un email valide.', 'theme_base'); ?></p>
                <?php endif; ?>
                <?php if (in_array('phone', $form_errors, true)): ?>
                    <p><?= esc_html__('Veuillez entrer un numéro de téléphone valide.', 'theme_base'); ?></p>
                <?php endif; ?>
                <?php if (in_array('message', $form_errors, true)): ?>
                    <p><?= esc_html__('Le message ne peut pas être vide.', 'theme_base'); ?></p>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($form_error === 'security'): ?>
        <div class="form-error">
            <p><?= esc_html__('Vérification de sécurité échouée. Veuillez réessayer.', 'theme_base'); ?></p>
        </div>
    <?php elseif ($form_error === 'spam'): ?>
        <div class="form-error">
            <p><?= esc_html__('Spam détecté.', 'theme_base'); ?></p>
        </div>
    <?php elseif ($form_error === 'email_failed'): ?>
        <div class="form-error">
            <p><?= esc_html__('Erreur lors de l\'envoi. Veuillez réessayer plus tard.', 'theme_base'); ?></p>
        </div>
    <?php endif; ?>

    <?php if ($form_success): ?>
        <div class="form-success">
            <p><?= esc_html__('Votre message a été envoyé avec succès. Nous vous répondrons bientôt.', 'theme_base'); ?></p>
        </div>
    <?php endif; ?>
</div>
