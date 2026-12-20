<?php

use Theme_base\Account;
use Theme_base\Personalisation;

defined('ABSPATH') || exit;

$order           = $args['order'] ?? null;
$editable        = ! empty($args['editable']);
$is_past         = ! empty($args['is_past']);
$deadline_locked = ! empty($args['deadline_locked']);
$deadline        = ($args['deadline'] ?? null) instanceof DateTimeImmutable ? $args['deadline'] : null;
$finalized       = ! empty($args['finalized']);
$fields          = is_array($args['fields'] ?? null) ? $args['fields'] : [];
$values          = is_array($args['values'] ?? null) ? $args['values'] : [];
$errors          = is_array($args['errors'] ?? null) ? $args['errors'] : [];
$saved           = ! empty($args['saved']);
$contact_link    = is_array($args['contact_link'] ?? null) ? $args['contact_link'] : [];
$save_action     = (string) ($args['save_action'] ?? '');

if (! $order instanceof WC_Order) {
    return;
}

$title     = Account::text('label_location', 'Adresse de livraison');
$formatted = $order->get_formatted_shipping_address() ?: $order->get_formatted_billing_address();
?>

<section id="lumiboo-shipping" class="section-order-shipping" aria-labelledby="lumiboo-shipping-title">
    <div class="section-header">
        <h2 id="lumiboo-shipping-title" class="section-title"><?php echo esc_html($title); ?></h2>
        <?php if ($editable) : ?>
            <div class="content-wysiwyg">
                <?php echo wpautop(Personalisation::text('shipping_open_intro', "Vous pouvez modifier votre adresse de livraison jusqu'à 7 jours avant votre événement")); ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($saved) : ?>
        <div class="form-messages" role="status">
            <div class="form-success form-message">
                <div class="form-message-content">
                    <p><?php esc_html_e('Adresse de livraison enregistrée.', 'theme_base'); ?></p>
                </div>
            </div>
        </div>
    <?php elseif ($errors !== []) : ?>
        <div class="form-messages" role="alert">
            <div class="form-error form-message">
                <div class="form-message-content">
                    <?php foreach ($errors as $error) : ?>
                        <p><?php echo esc_html((string) $error); ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($editable) : ?>

        <form method="post" class="lumiboo-order-shipping-form woocommerce-address-fields" novalidate>
            <input type="hidden" name="lumiboo_action" value="<?php echo esc_attr($save_action); ?>">
            <input type="hidden" name="order_id" value="<?php echo esc_attr((string) $order->get_id()); ?>">
            <?php wp_nonce_field($save_action . '_' . (int) $order->get_id()); ?>

            <div class="woocommerce-address-fields__field-wrapper">
                <?php
                foreach ($fields as $key => $field) {
                    if (! empty($field['hidden'])) {
                        continue;
                    }
                    woocommerce_form_field($key, $field, $values[$key] ?? '');
                }
                ?>
            </div>

            <p class="lumiboo-order-shipping-actions">
                <button type="submit" class="button"><?php esc_html_e('Enregistrer l’adresse', 'theme_base'); ?></button>
            </p>
        </form>
    <?php else : ?>
        <div class="lumiboo-order-shipping-readonly">
            <?php if ($formatted !== '') : ?>
                <address><?php echo wp_kses_post($formatted); ?></address>
            <?php endif; ?>

            <p class="lumiboo-order-shipping-note">
                <?php
                if ($deadline_locked && ! $is_past && ! $finalized) {
                    if ($deadline instanceof DateTimeImmutable) {
                        echo esc_html(sprintf(
                            __('L’adresse de livraison ne peut plus être modifiée en ligne depuis J−7 (%s à 00h00).', 'theme_base'),
                            wp_date((string) get_option('date_format'), $deadline->getTimestamp())
                        ));
                    } else {
                        esc_html_e('L’adresse de livraison ne peut plus être modifiée en ligne depuis J−7.', 'theme_base');
                    }
                } elseif ($finalized && ! $is_past) {
                    esc_html_e('L’expédition de cette commande étant déjà finalisée, l’adresse de livraison ne peut plus être modifiée en ligne.', 'theme_base');
                } else {
                    esc_html_e('L’adresse de livraison de cette commande ne peut plus être modifiée en ligne.', 'theme_base');
                }
                ?>
                <?php if ($contact_link !== []) : ?>
                    <?php esc_html_e('Pour toute demande,', 'theme_base'); ?>
                    <a href="<?php echo esc_url($contact_link['url']); ?>" <?php echo ! empty($contact_link['target']) ? 'target="' . esc_attr($contact_link['target']) . '" rel="noopener"' : ''; ?>><?php echo esc_html((string) ($contact_link['title'] ?? __('contactez notre service client.', 'theme_base'))); ?></a>
                <?php else : ?>
                    <?php esc_html_e('Pour toute demande, veuillez contacter notre service client.', 'theme_base'); ?>
                <?php endif; ?>
            </p>
        </div>
    <?php endif; ?>
</section>