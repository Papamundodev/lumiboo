<?php

namespace Theme_base;

class Impressions
{
    public static function register(): void
    {
        add_action('yith_wcbk_new_booking', [self::class, 'snapshot'], 20, 2);
    }

    public static function snapshot(int $booking_id, \YITH_WCBK_Booking $booking): void
    {
        if ($booking_id <= 0 || Family::forBooking($booking) !== 'premium') {
            return;
        }

        $tier = self::detectTier($booking);

        if ($tier === null) {
            return;
        }

        update_field('lumiboo_prints', $tier, 'yith_booking_' . $booking_id);
    }

    /**
     * Label of a stored prints tier, from the choices of the ACF field
     * `lumiboo_prints`. Null when the tier is unknown.
     */
    public static function marketingLabel(?string $tier): ?string
    {
        if ($tier === null || $tier === '' || ! function_exists('acf_get_field')) {
            return null;
        }

        $field = acf_get_field('field_lumiboo_prints');
        $label = is_array($field) ? trim((string) ($field['choices'][$tier] ?? '')) : '';

        return $label !== '' ? $label : null;
    }

    public static function detectTier(\YITH_WCBK_Booking $booking): ?string
    {
        if (Family::forBooking($booking) !== 'premium') {
            return null;
        }

        $item = self::orderItem($booking);

        if ($item === null) {
            return null;
        }

        $addon_ids = array_map('intval', (array) apply_filters(
            'lumiboo_impressions_wapo_addon_ids',
            [WapoAddons::id(WapoAddons::FORMULA)]
        ));

        $meta = $item->get_meta('_ywapo_meta_data');

        if (! is_array($meta)) {
            return null;
        }

        foreach ($meta as $group) {
            if (! is_array($group)) {
                continue;
            }

            foreach ($group as $addon) {
                if (! is_array($addon)) {
                    continue;
                }

                $id = (int) ($addon['addon_id'] ?? 0);

                if ($id === 0 || ! in_array($id, $addon_ids, true)) {
                    continue;
                }

                $tier = self::OPTION_TO_TIER[(int) ($addon['option_id'] ?? -1)] ?? null;

                if ($tier !== null) {
                    return $tier;
                }
            }
        }

        return null;
    }

    private const OPTION_TO_TIER = [
        0 => '400',
        1 => '800',
        2 => 'unlimited',
    ];

    private static function orderItem(\YITH_WCBK_Booking $booking): ?\WC_Order_Item_Product
    {
        $item_id = (int) $booking->get_order_item_id();

        if ($item_id <= 0) {
            return null;
        }

        $order = wc_get_order((int) $booking->get_order_id());

        if (! $order instanceof \WC_Order) {
            return null;
        }

        $item = $order->get_item($item_id);

        return $item instanceof \WC_Order_Item_Product ? $item : null;
    }
}
