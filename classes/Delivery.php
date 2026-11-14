<?php

namespace Theme_base;

/**
 * Delivery data of one booking, for the account card.
 *
 * Staff override on the booking (ACF `lumiboo_shipping_mode` / `lumiboo_location`)
 * wins; otherwise the customer's product-page choices (WAPO add-ons on the order line).
 */
class Delivery
{
    public const PICKUP   = 'pickup';
    public const DELIVERY = 'delivery';
    public const DHL      = 'dhl';

    // WAPO add-ons (wp_yith_wapo_addons): #5 mode, #7 pickup point, #9 canton.
    private const MODE_ADDON_ID   = 5;
    private const POINT_ADDON_ID  = 7;
    private const CANTON_ADDON_ID = 9;

    private const MODE_OPTIONS = [
        0 => self::DELIVERY,
        1 => self::PICKUP,
    ];

    /**
     * @return array{mode: string, location: string}
     */
    public static function ofBooking(\YITH_WCBK_Booking $booking, \WC_Order $order, string $gamme): array
    {
        $pid = 'yith_booking_' . (int) $booking->get_id();

        $mode     = function_exists('get_field') ? (string) (get_field('lumiboo_shipping_mode', $pid) ?: '') : '';
        $location = function_exists('get_field') ? trim((string) (get_field('lumiboo_location', $pid) ?: '')) : '';

        $addons = self::addons($booking, $order);

        if ($mode === '') {
            $mode = $gamme === Gamme::STUDIO
                ? self::DHL
                : (self::MODE_OPTIONS[$addons[self::MODE_ADDON_ID]['option_id'] ?? -1] ?? '');
        }

        if ($location === '') {
            $location = self::locationFor($mode, $addons, $order);
        }

        return ['mode' => $mode, 'location' => $location];
    }

    private static function locationFor(string $mode, array $addons, \WC_Order $order): string
    {
        switch ($mode) {
            case self::PICKUP:
                return $addons[self::POINT_ADDON_ID]['value'] ?? '';
            case self::DELIVERY:
                $canton = $addons[self::CANTON_ADDON_ID]['value'] ?? '';
                return implode(' – ', array_filter([self::address($order), $canton]));
            case self::DHL:
                return self::address($order);
            default:
                return '';
        }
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
