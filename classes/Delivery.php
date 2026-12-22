<?php

namespace Theme_base;

/**
 * Delivery data of one booking, for the account card.
 *
 * Mode, pickup point and canton are copied from the order line onto the booking
 * ACF at creation (editable by staff afterwards); the account only reads the ACF.
 */
class Delivery
{
    public const PICKUP   = 'pickup';
    public const DELIVERY = 'delivery';
    public const DHL      = 'dhl';

    // Option position in the WAPO mode add-on.
    private const MODE_OPTIONS = [
        0 => self::DELIVERY,
        1 => self::PICKUP,
    ];

    private const SAVE_ACTION = 'lumiboo_save_order_shipping';

    private static array $errors = [];

    public static function register(): void
    {
        add_action('woocommerce_view_order', [self::class, 'renderOrderAddress'], 7, 1);
        add_action('template_redirect', [self::class, 'handleOrderAddressSave']);
        add_action('wp_enqueue_scripts', [self::class, 'enqueueAddressScripts'], 20);
        add_action('yith_wcbk_new_booking', [self::class, 'snapshot'], 20, 2);
    }

    /**
     * Copies the delivery choice onto the new booking. Values already present
     * are kept; without a WAPO mode, the product default mode is stored.
     */
    public static function snapshot(int $booking_id, \YITH_WCBK_Booking $booking): void
    {
        $family = Family::forBooking($booking);

        if ($booking_id <= 0 || $family === null || ! function_exists('update_field')) {
            return;
        }

        $pid = 'yith_booking_' . $booking_id;

        if ((string) get_field('lumiboo_shipping_mode', $pid, false) !== '') {
            return;
        }

        $order  = wc_get_order((int) $booking->get_order_id());
        $addons = $order instanceof \WC_Order ? self::addons($booking, $order) : [];
        $mode   = self::modeFromOption($addons[WapoAddons::id(WapoAddons::MODE)]['option_id'] ?? null);

        if ($mode === '') {
            $mode = Family::defaultShippingMode((int) $booking->get_product_id());
        }

        if ($mode === '') {
            return;
        }

        update_field('field_lumiboo_shipping_mode_' . $family, $mode, $pid);

        $point  = $addons[WapoAddons::id(WapoAddons::PICKUP_POINT)]['value'] ?? '';
        $canton = $addons[WapoAddons::id(WapoAddons::CANTON)]['value'] ?? '';

        if ($mode === self::PICKUP && $point !== '' && (string) get_field('lumiboo_location', $pid, false) === '') {
            update_field('field_lumiboo_location_' . $family, $point, $pid);
        }

        if ($mode === self::DELIVERY && $family === Family::PREMIUM && $canton !== '' && (string) get_field('lumiboo_delivery_canton', $pid, false) === '') {
            update_field('field_lumiboo_delivery_canton', $canton, $pid);
        }
    }

    public static function modeFromOption(?int $option_id): string
    {
        return self::MODE_OPTIONS[$option_id ?? -1] ?? '';
    }

    public static function enqueueAddressScripts(): void
    {
        if (! function_exists('is_wc_endpoint_url') || ! is_wc_endpoint_url('view-order')) {
            return;
        }

        wp_enqueue_script('wc-country-select');
        wp_enqueue_script('wc-address-i18n');
    }

    /**
     * @return array{mode: string, location: string}
     */
    public static function ofBooking(\YITH_WCBK_Booking $booking, \WC_Order $order): array
    {
        $pid  = 'yith_booking_' . (int) $booking->get_id();
        $mode = function_exists('get_field') ? (string) (get_field('lumiboo_shipping_mode', $pid) ?: '') : '';

        if ($mode === '') {
            $mode = Family::defaultShippingMode((int) $booking->get_product_id());
        }

        // Order shipping address is source of truth for delivery/dhl; ACF location applies to pickup only.
        switch ($mode) {
            case self::PICKUP:
                $location = function_exists('get_field') ? trim((string) (get_field('lumiboo_location', $pid) ?: '')) : '';
                break;
            case self::DELIVERY:
            case self::DHL:
                $location = self::address($order);
                break;
            default:
                $location = '';
        }

        return ['mode' => $mode, 'location' => $location];
    }

    public static function orderState(\WC_Order $order): ?array
    {
        if (! function_exists('yith_wcbk')) {
            return null;
        }

        $yith = yith_wcbk();
        if (! isset($yith->booking_helper) || ! method_exists($yith->booking_helper, 'get_bookings_by_order')) {
            return null;
        }

        $bookings = (array) $yith->booking_helper->get_bookings_by_order($order->get_id());
        $modes    = [];
        $has_past = false;
        $locked   = false;
        $deadline = null;

        foreach ($bookings as $booking) {
            if (! $booking instanceof \YITH_WCBK_Booking) {
                continue;
            }

            $dossier = Dossier::fromBooking($booking, $order);
            if ($dossier === null) {
                continue;
            }

            $mode = (string) ($dossier['shipping_mode'] ?? '');
            if ($mode !== self::DELIVERY && $mode !== self::DHL) {
                continue;
            }

            $modes[] = $mode;

            if (! empty($dossier['is_past'])) {
                $has_past = true;
            }

            if (Deadline::isLocked($dossier)) {
                $locked = true;
            }

            $booking_deadline = Deadline::of($dossier);
            if ($booking_deadline instanceof \DateTimeImmutable && ($deadline === null || $booking_deadline < $deadline)) {
                $deadline = $booking_deadline;
            }
        }

        if ($modes === []) {
            return null;
        }

        $mode      = in_array(self::DHL, $modes, true) ? self::DHL : self::DELIVERY;
        $status    = $order->get_status();
        $finalized = self::isShipmentFinalized($order);
        $allowed   = (array) apply_filters(
            $mode === self::DHL ? 'lumiboo_dhl_editable_statuses' : 'lumiboo_delivery_editable_statuses',
            ['pending', 'on-hold', 'processing'],
            $order
        );
        $allowed   = (array) apply_filters('lumiboo_shipping_editable_statuses', $allowed, $order, $mode);

        $editable = ! $has_past
            && ! $locked
            && ! $finalized
            && in_array($status, $allowed, true);

        return [
            'mode'            => $mode,
            'editable'        => $editable,
            'is_past'         => $has_past,
            'deadline_locked' => $locked,
            'deadline'        => $deadline,
            'finalized'       => $finalized,
        ];
    }

    public static function renderOrderAddress($order_id): void
    {
        $order = self::customerOrder((int) $order_id);
        if ($order === null) {
            return;
        }

        $state = self::orderState($order);
        if ($state === null) {
            return;
        }

        $oid    = (int) $order->get_id();
        $errors = self::$errors[$oid] ?? [];
        $saved  = isset($_GET['lumiboo_shipping']) && sanitize_key(wp_unslash((string) $_GET['lumiboo_shipping'])) === 'saved';

        $values  = self::formValues($order, $errors !== []);
        $country = (string) ($values['shipping_country'] ?? '');
        $fields  = self::shippingFields($country);

        $contact_link = Personalisation::link('locked_link') ?: Personalisation::link('help_link');

        get_template_part('partials/account/order-shipping', null, [
            'order'           => $order,
            'mode'            => $state['mode'],
            'editable'        => $state['editable'],
            'is_past'         => $state['is_past'],
            'deadline_locked' => $state['deadline_locked'],
            'deadline'        => $state['deadline'],
            'finalized'       => $state['finalized'],
            'fields'          => $fields,
            'values'          => $values,
            'errors'          => $errors,
            'saved'           => $saved,
            'contact_link'    => $contact_link,
            'save_action'     => self::SAVE_ACTION,
        ]);
    }

    public static function handleOrderAddressSave(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            return;
        }

        $action = isset($_POST['lumiboo_action']) ? sanitize_key(wp_unslash((string) $_POST['lumiboo_action'])) : '';
        if ($action !== self::SAVE_ACTION) {
            return;
        }

        $order_id = isset($_POST['order_id']) ? absint(wp_unslash($_POST['order_id'])) : 0;
        if ($order_id <= 0 || ! is_user_logged_in()) {
            return;
        }

        $nonce = isset($_POST['_wpnonce']) ? sanitize_text_field(wp_unslash((string) $_POST['_wpnonce'])) : '';
        if (! wp_verify_nonce($nonce, self::SAVE_ACTION . '_' . $order_id)) {
            return;
        }

        $order = self::customerOrder($order_id);
        if ($order === null) {
            return;
        }

        $state = self::orderState($order);
        if ($state === null || empty($state['editable'])) {
            $message = is_array($state) && ! empty($state['deadline_locked']) && empty($state['is_past']) && empty($state['finalized'])
                ? __('L’adresse de livraison ne peut plus être modifiée en ligne depuis J−7.', 'theme_base')
                : __('Cette adresse de livraison ne peut plus être modifiée directement.', 'theme_base');

            self::$errors[$order_id] = [$message];
            return;
        }

        $country   = isset($_POST['shipping_country']) ? wc_clean(wp_unslash((string) $_POST['shipping_country'])) : '';
        $countries = WC()->countries->get_shipping_countries();
        $errors    = [];

        if ($country === '' || ! isset($countries[$country])) {
            $errors[] = __('Veuillez sélectionner un pays de livraison valide.', 'theme_base');
            $country  = (string) ($order->get_shipping_country() ?: WC()->countries->get_base_country());
        }

        $fields = self::shippingFields($country);
        $clean  = [];

        foreach ($fields as $key => $field) {
            if (! str_starts_with((string) $key, 'shipping_') || ! empty($field['hidden'])) {
                continue;
            }

            $value = isset($_POST[$key]) ? wc_clean(wp_unslash($_POST[$key])) : '';
            if (is_array($value)) {
                $value = implode(', ', $value);
            }

            $label = wp_strip_all_tags((string) ($field['label'] ?? $key));

            if (! empty($field['required']) && $value === '') {
                $errors[] = sprintf(__('%s est un champ obligatoire.', 'theme_base'), $label);
                continue;
            }

            if ($value !== '' && ! empty($field['validate']) && is_array($field['validate'])) {
                foreach ($field['validate'] as $rule) {
                    if ($rule === 'postcode') {
                        $value = wc_format_postcode($value, $country);
                        if (! \WC_Validation::is_postcode($value, $country)) {
                            $errors[] = __('Veuillez saisir un code postal valide.', 'theme_base');
                        }
                    } elseif ($rule === 'phone' && ! \WC_Validation::is_phone($value, $country)) {
                        $errors[] = sprintf(__('%s n’est pas un numéro de téléphone valide.', 'theme_base'), $label);
                    }
                }
            }

            $clean[$key] = $value;
        }

        if ($errors !== []) {
            self::$errors[$order_id] = $errors;
            return;
        }

        $before = $order->get_formatted_shipping_address();

        foreach ($clean as $key => $value) {
            if (is_callable([$order, 'set_' . $key])) {
                $order->{'set_' . $key}($value);
            }
        }

        $order->save();

        $after = $order->get_formatted_shipping_address();
        if ($before !== $after) {
            $order->add_order_note(sprintf(
                __('Adresse de livraison modifiée par le client : %s', 'theme_base'),
                wp_strip_all_tags(str_replace('<br/>', ', ', (string) $after))
            ));
        }

        $target  = $order->get_view_order_url();
        $booking = isset($_GET['booking']) ? sanitize_text_field(wp_unslash((string) $_GET['booking'])) : '';
        if ($booking !== '' && ctype_digit($booking)) {
            $target = add_query_arg('booking', $booking, $target);
        }

        wp_safe_redirect(add_query_arg('lumiboo_shipping', 'saved', $target) . '#lumiboo-shipping');
        exit;
    }

    private static function isShipmentFinalized(\WC_Order $order): bool
    {
        $meta_keys = [
            '_wc_shipment_tracking_items',
            '_starshipit_tracking_number',
            '_dhl_tracking_number',
            '_tracking_number',
            'tracking_number',
            '_lumiboo_shipment_finalized',
        ];

        $finalized = false;

        foreach ($meta_keys as $key) {
            $value = $order->get_meta($key, true);
            if (is_string($value)) {
                $value = trim($value);
            }

            if (! empty($value)) {
                $finalized = true;
                break;
            }
        }

        return (bool) apply_filters('lumiboo_shipping_shipment_finalized', $finalized, $order);
    }

    private static function customerOrder(int $order_id): ?\WC_Order
    {
        if ($order_id <= 0 || ! is_user_logged_in()) {
            return null;
        }

        $order = wc_get_order($order_id);
        if (! $order instanceof \WC_Order) {
            return null;
        }

        if ((int) $order->get_user_id() !== get_current_user_id()) {
            return null;
        }

        if (! in_array($order->get_status(), Dossier::eligibleStatuses(), true)) {
            return null;
        }

        return $order;
    }

    private static function formValues(\WC_Order $order, bool $from_post): array
    {
        $type = trim((string) $order->get_shipping_address_1()) !== '' ? 'shipping' : 'billing';
        $base = $order->get_address($type);
        $out  = [];

        foreach ($base as $prop => $val) {
            $key       = 'shipping_' . $prop;
            $out[$key] = $from_post && isset($_POST[$key])
                ? (string) wc_clean(wp_unslash($_POST[$key]))
                : (string) $val;
        }

        if (($out['shipping_country'] ?? '') === '') {
            $out['shipping_country'] = (string) WC()->countries->get_base_country();
        }

        return $out;
    }

    private static function shippingFields(string $country): array
    {
        if ($country === '') {
            $country = (string) WC()->countries->get_base_country();
        }

        $fields = WC()->countries->get_address_fields($country, 'shipping_');
        $locale = WC()->countries->get_country_locale()[$country] ?? [];
        $states = WC()->countries->get_states($country);

        foreach ($fields as $key => &$field) {
            if (! str_starts_with((string) $key, 'shipping_')) {
                continue;
            }

            $short = substr((string) $key, strlen('shipping_'));
            if (isset($locale[$short]) && is_array($locale[$short])) {
                foreach (['label', 'required', 'hidden'] as $attr) {
                    if (array_key_exists($attr, $locale[$short])) {
                        $field[$attr] = $locale[$short][$attr];
                    }
                }
            }

            if ($short === 'state' && is_array($states) && $states === []) {
                $field['required'] = false;
                $field['hidden']   = true;
            }

            if (! empty($field['hidden'])) {
                $field['required'] = false;
            }
        }
        unset($field);

        return $fields;
    }

    // Shipping address, or billing when the order has none.
    private static function address(\WC_Order $order): string
    {
        $type = trim((string) $order->get_shipping_address_1()) !== '' ? 'shipping' : 'billing';
        $data = $order->get_address($type);

        $street = trim(implode(' ', array_filter([$data['address_1'] ?? '', $data['address_2'] ?? ''])));
        $city   = trim(implode(' ', array_filter([$data['postcode'] ?? '', $data['city'] ?? ''])));

        return implode(', ', array_filter([$street, $city]));
    }

    /**
     * @return array<int, array{option_id: int, value: string}>
     */
    private static function addons(\YITH_WCBK_Booking $booking, \WC_Order $order): array
    {
        $item = $order->get_item((int) $booking->get_order_item_id());

        if (! $item instanceof \WC_Order_Item_Product) {
            return [];
        }

        $meta = $item->get_meta('_ywapo_meta_data');
        $out  = [];

        foreach ((array) $meta as $group) {
            foreach ((array) $group as $addon) {
                if (! is_array($addon) || empty($addon['addon_id'])) {
                    continue;
                }

                $out[(int) $addon['addon_id']] = [
                    'option_id' => (int) ($addon['option_id'] ?? -1),
                    'value'     => trim((string) ($addon['addon_value'] ?? '')),
                ];
            }
        }

        return $out;
    }
}
