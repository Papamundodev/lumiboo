<?php

namespace Theme_base;

class Family
{
    public const PREMIUM = 'premium';

    public const STUDIO = 'studio';

    private const WORKFLOWS = [
        self::PREMIUM,
        self::STUDIO,
    ];

    private const SHIPPING_MODES = [
        Delivery::DHL,
        Delivery::DELIVERY,
        Delivery::PICKUP,
    ];

    public static function register(): void
    {
        add_filter('acf/decode_post_id', [self::class, 'decodeBookingPostId'], 10, 2);
    }

    public static function decodeBookingPostId(array $decoded, $post_id): array
    {
        if (! is_string($post_id) || ! str_starts_with($post_id, 'yith_booking_')) {
            return $decoded;
        }

        $id = (int) substr($post_id, strlen('yith_booking_'));

        if ($id <= 0 || (string) $id !== substr($post_id, strlen('yith_booking_'))) {
            return $decoded;
        }

        return [
            'type' => 'post',
            'id'   => $id,
        ];
    }

    public static function forProduct(int $product_id): ?string
    {
        if ($product_id <= 0 || ! function_exists('get_field')) {
            return null;
        }

        $workflow = get_field('lumiboo_workflow', $product_id);

        return is_string($workflow) && in_array($workflow, self::WORKFLOWS, true)
            ? $workflow
            : null;
    }

    public static function defaultShippingMode(int $product_id): string
    {
        if ($product_id <= 0 || ! function_exists('get_field')) {
            return '';
        }

        $mode = get_field('lumiboo_default_shipping_mode', $product_id);

        return is_string($mode) && in_array($mode, self::SHIPPING_MODES, true)
            ? $mode
            : '';
    }

    public static function forBooking(\YITH_WCBK_Booking $booking): ?string
    {
        return self::forProduct((int) $booking->get_product_id());
    }
}
