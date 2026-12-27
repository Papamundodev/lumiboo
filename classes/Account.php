<?php

namespace Theme_base;

class Account
{

    private const PASSWORD_PENDING = '_lumiboo_password_pending';

    // « Informations personnelles » fields stored on the WC customer billing props,
    // shared with checkout, « Adresses » and the admin user profile.
    private const BILLING_FIELDS = [
        'account_billing_phone'   => 'phone',
        'account_billing_company' => 'company',
    ];

    public static function register(): void
    {

        add_filter('woocommerce_checkout_registration_required', '__return_true');
        add_filter('woocommerce_checkout_registration_enabled', '__return_true');
        add_filter(
            'option_woocommerce_registration_generate_password',
            [self::class, 'forceGeneratedPassword']
        );

        add_action(
            'woocommerce_checkout_order_processed',
            [self::class, 'ensureCustomerAccount'],
            10,
            3
        );

        add_action('woocommerce_created_customer', [self::class, 'flagPasswordPending'], 10, 3);
        add_action('after_password_reset', [self::class, 'clearPasswordPending']);

        add_action('woocommerce_thankyou', [self::class, 'renderOrderReceived'], 5);

        add_filter('woocommerce_account_menu_items', [self::class, 'filterMenuItems']);
        add_filter('woocommerce_account_menu_item_classes', [self::class, 'activateDashboardOnOrder'], 10, 2);
        add_action('wp_enqueue_scripts', [self::class, 'enqueueAssets'], 20);

        add_filter('odometer_plugin_account_should_render', [self::class, 'isAccountPage']);
        add_action('theme_account_hero', [self::class, 'renderHero']);
        add_action('template_redirect', [self::class, 'redirectViewBooking']);

        add_action('woocommerce_edit_account_form_fields', [self::class, 'renderBillingFields']);
        add_filter('woocommerce_save_account_details_required_fields', [self::class, 'requireBillingFields']);
        add_action('woocommerce_save_account_details_errors', [self::class, 'validateBillingFields']);
        add_action('woocommerce_save_account_details', [self::class, 'saveBillingFields']);
    }

    private static function postedValue(string $key): ?string
    {
        // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce checked by WC_Form_Handler::save_account_details().
        return isset($_POST[$key]) ? wc_clean(wp_unslash($_POST[$key])) : null;
    }

    public static function renderBillingFields(): void
    {
        $customer = new \WC_Customer(get_current_user_id());

        // On a failed save the form is re-rendered: keep what the user typed.
        $phone   = self::postedValue('account_billing_phone') ?? $customer->get_billing_phone();
        $company = self::postedValue('account_billing_company') ?? $customer->get_billing_company();

        woocommerce_form_field('account_billing_phone', [
            'type'         => 'tel',
            'label'        => __('Téléphone', 'lumiboo'),
            'required'     => true,
            'autocomplete' => 'tel',
            'class'        => ['woocommerce-form-row', 'woocommerce-form-row--first', 'form-row-first'],
            'input_class'  => ['woocommerce-Input', 'woocommerce-Input--text'],
        ], $phone);

        woocommerce_form_field('account_billing_company', [
            'type'         => 'text',
            'label'        => __("Nom de l'entreprise", 'lumiboo'),
            'required'     => false,
            'autocomplete' => 'organization',
            'class'        => ['woocommerce-form-row', 'woocommerce-form-row--last', 'form-row-last'],
            'input_class'  => ['woocommerce-Input', 'woocommerce-Input--text'],
        ], $company);

        echo '<div class="clear"></div>';
    }

    public static function requireBillingFields(array $fields): array
    {
        $fields['account_billing_phone'] = __('Téléphone', 'lumiboo');

        return $fields;
    }

    public static function validateBillingFields(\WP_Error $errors): void
    {
        $phone = self::postedValue('account_billing_phone');

        if ($phone !== null && $phone !== '' && ! \WC_Validation::is_phone($phone)) {
            $errors->add('account_billing_phone', __('Veuillez saisir un numéro de téléphone valide.', 'lumiboo'));
        }
    }

    // Only fires once WooCommerce validation passed (nonce, required fields, errors above).
    public static function saveBillingFields($user_id): void
    {
        $customer = new \WC_Customer((int) $user_id);
        $changed  = false;

        foreach (self::BILLING_FIELDS as $key => $prop) {
            $value = self::postedValue($key);

            if ($value === null) {
                continue;
            }

            $customer->{'set_billing_' . $prop}($value);
            $changed = true;
        }

        if ($changed) {
            $customer->save();
        }
    }

    // YITH « view-booking » page (linked from YITH emails and « Voir » buttons) → the booking block on the order page.
    public static function redirectViewBooking(): void
    {
        global $wp;

        if (! function_exists('is_account_page') || ! is_account_page() || ! function_exists('yith_wcbk')) {
            return;
        }

        $endpoint = yith_wcbk()->endpoints->get_endpoint('view-booking');

        if (! isset($wp->query_vars[$endpoint])) {
            return;
        }

        $dossier = Dossier::findBookingForCurrentUser((string) absint($wp->query_vars[$endpoint]));
        $url     = $dossier !== null ? Personalisation::viewOrderUrl($dossier) : '';

        wp_safe_redirect(
            $url !== '' ? $url . '#lumiboo-booking-' . $dossier['id'] : wc_get_page_permalink('myaccount')
        );
        exit;
    }

    // External invoice link (ACF link on the order), or [] when empty (spec §12.4).
    public static function invoiceLink($order): array
    {
        if (! $order instanceof \WC_Order || ! function_exists('get_field')) {
            return [];
        }

        return self::validLink(get_field('lumiboo_invoice', 'woo_order_' . $order->get_id()));
    }

    // Studio deliverables (spec §12.2): external link, only once the booking is past.
    public static function bookingLink(array $dossier, string $type): array
    {
        if (empty($dossier['is_past'])) {
            return [];
        }

        return self::validLink($dossier[$type . '_link'] ?? null);
    }

    public static function validLink($value): array
    {
        return is_array($value) && ! empty($value['url']) ? $value : [];
    }

    public static function isAccountPage($should_render = false): bool
    {
        return function_exists('is_account_page') && is_account_page() && is_user_logged_in();
    }

    public static function renderHero(): void
    {
        if (! is_user_logged_in()) {
            return;
        }

        get_template_part('partials/account/hero', null, [
            'counters' => self::counters(),
            'review'   => function_exists('get_field') ? get_field('lumiboo_account_google_review', 'option') : null,
        ]);
    }

    /**
     * Same bookings as the lists (Dossier::eligibleStatuses()).
     * done: bookings in « Réservations passées ».
     * pending: upcoming bookings, still editable, personalisation incomplete.
     *
     * @return array{done: int, pending: int}
     */
    public static function counters(): array
    {
        $done    = 0;
        $pending = 0;

        foreach (Dossier::bookingsForCurrentUser() as $dossier) {
            if (! empty($dossier['is_past'])) {
                $done++;
                continue;
            }

            if (empty($dossier['is_locked']) && ! Progress::ofBooking($dossier)['complete']) {
                $pending++;
            }
        }

        return ['done' => $done, 'pending' => $pending];
    }

    // The order page is reached from the reservation cards: keep « Mon espace Lumiboo » active instead of « Mes réservations ».
    public static function activateDashboardOnOrder(array $classes, string $endpoint): array
    {
        if (! is_wc_endpoint_url('view-order')) {
            return $classes;
        }

        if ($endpoint === 'dashboard' && ! in_array('is-active', $classes, true)) {
            $classes[] = 'is-active';
        } elseif ($endpoint === 'orders') {
            $classes = array_values(array_diff($classes, ['is-active']));
        }

        return $classes;
    }

    public static function enqueueAssets(): void
    {
        if (! function_exists('is_account_page') || ! is_account_page()) {
            return;
        }

        $vite = Vite::instance();

        if ($vite instanceof Vite) {
            $vite->enqueueNamed('account');
        }
    }

    public static function forceGeneratedPassword($value): string
    {
        return 'yes';
    }

    public static function ensureCustomerAccount($order_id, $posted_data = [], $order = null): void
    {
        $order = $order instanceof \WC_Order ? $order : wc_get_order($order_id);

        if (! $order instanceof \WC_Order || $order->get_user_id() > 0) {
            return;
        }

        $email = $order->get_billing_email();

        if (! is_email($email) || email_exists($email)) {
            return;
        }

        $customer_id = wc_create_new_customer($email, '', '', [
            'first_name' => $order->get_billing_first_name(),
            'last_name'  => $order->get_billing_last_name(),
        ]);

        if (is_wp_error($customer_id)) {
            return;
        }

        $order->set_customer_id($customer_id);
        $order->save();

        $customer = new \WC_Customer($customer_id);
        $customer->set_props($order->get_address('billing'));
        $customer->save();
    }

    public static function flagPasswordPending($customer_id, $new_customer_data = [], $password_generated = false): void
    {
        if ($password_generated) {
            update_user_meta((int) $customer_id, self::PASSWORD_PENDING, '1');
        }
    }

    public static function clearPasswordPending($user): void
    {
        if ($user instanceof \WP_User) {
            delete_user_meta($user->ID, self::PASSWORD_PENDING);
        }
    }

    public static function renderOrderReceived($order_id): void
    {
        $order = wc_get_order($order_id);

        if (! $order instanceof \WC_Order || $order->has_status('failed')) {
            return;
        }

        $owner_id = (int) $order->get_user_id();

        get_template_part('partials/account/order-received', null, [
            'order'            => $order,
            'is_owner'         => is_user_logged_in() && $owner_id > 0 && $owner_id === get_current_user_id(),
            'has_account'      => $owner_id > 0,
            'password_pending' => $owner_id > 0
                && get_user_meta($owner_id, self::PASSWORD_PENDING, true) === '1',
        ]);
    }

    public static function text(string $key, string $default = ''): string
    {
        if (! function_exists('get_field')) {
            return $default;
        }

        $value = get_field('lumiboo_account_' . $key, 'option');

        return is_string($value) && trim($value) !== '' ? trim($value) : $default;
    }

    public static function filterMenuItems(array $items): array
    {
        $labels = [
            'dashboard'    => self::text('menu_dashboard', 'Mon espace Lumiboo'),
            'orders'       => self::text('menu_orders', 'Mes commandes'),
            'edit-account' => self::text('menu_edit_account', 'Informations personnelles'),
            'edit-address' => self::text('menu_edit_address', 'Adresses'),
        ];

        foreach ($labels as $key => $label) {
            if (isset($items[$key])) {
                $items[$key] = $label;
            }
        }

        return $items;
    }

    public static function bookingTitle(array $dossier): string
    {
        $product_id = (int) ($dossier['product_id'] ?? 0);
        $product    = $product_id > 0 ? wc_get_product($product_id) : null;
        $title      = $product instanceof \WC_Product
            ? trim($product->get_name())
            : trim((string) ($dossier['title'] ?? ''));

        if ((string) ($dossier['workflow'] ?? '') === Family::PREMIUM) {
            $prints    = $dossier['prints'] ?? null;
            $marketing = Impressions::marketingLabel(is_string($prints) && $prints !== '' ? $prints : null);

            if ($marketing !== null) {
                $title .= ' – ' . $marketing;
            }
        }

        return $title;
    }

    public static function shippingLabel(array $dossier): string
    {
        switch ((string) ($dossier['shipping_mode'] ?? '')) {
            case Delivery::PICKUP:
                return self::text('shipping_pickup', 'Point de retrait');
            case Delivery::DELIVERY:
                return self::text('shipping_delivery', 'Livraison clé en main');
            case Delivery::DHL:
                return self::text('shipping_dhl', 'Livraison DHL');
            default:
                return '';
        }
    }
}
