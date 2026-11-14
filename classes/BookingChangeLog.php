<?php

namespace Theme_base;

// Order note only: must never touch items, totals, taxes or payments.
class BookingChangeLog
{
    private static array $before = [];

    public static function register(): void
    {
        add_action('acf/save_post', [self::class, 'capture'], 5);
        add_action('acf/save_post', [self::class, 'log'], 20);
    }

    public static function capture($post_id): void
    {
        $booking_id = self::bookingId($post_id);

        if ($booking_id !== null) {
            self::$before[$booking_id] = self::values($post_id);
        }
    }

    public static function log($post_id): void
    {
        $booking_id = self::bookingId($post_id);

        if ($booking_id === null || ! isset(self::$before[$booking_id])) {
            return;
        }

        $before = self::$before[$booking_id];
        unset(self::$before[$booking_id]);
        $after = self::values($post_id);

        $changes = [];

        if ($before['prints'] !== $after['prints']) {
            $changes[] = sprintf(
                /* translators: 1: previous formula, 2: new formula. */
                __('Formule modifiée : %1$s → %2$s', 'theme_base'),
                Impressions::marketingLabel($before['prints']) ?? '—',
                Impressions::marketingLabel($after['prints']) ?? '—'
            );
        }

        if ($before['studio'] !== $after['studio']) {
            $changes[] = sprintf(
                /* translators: 1: previous state, 2: new state. */
                __('Option entreprise : %1$s → %2$s', 'theme_base'),
                self::stateLabel($before['studio']),
                self::stateLabel($after['studio'])
            );
        }

        if ($changes === [] || ! function_exists('yith_get_booking')) {
            return;
        }

        $booking = yith_get_booking($booking_id);

        if (! $booking instanceof \YITH_WCBK_Booking) {
            return;
        }

        $order = wc_get_order((int) $booking->get_order_id());

        if (! $order instanceof \WC_Order) {
            return;
        }

        $order->add_order_note(sprintf(
            /* translators: 1: booking ID, 2: list of changes. */
            __('Réservation #%1$d — %2$s. Vérifier les éventuelles conséquences financières.', 'theme_base'),
            $booking_id,
            implode(' ; ', $changes)
        ));
    }

    private static function bookingId($post_id): ?int
    {
        if (! is_string($post_id) || ! str_starts_with($post_id, 'yith_booking_') || ! function_exists('get_field')) {
            return null;
        }

        $booking_id = (int) substr($post_id, strlen('yith_booking_'));

        return $booking_id > 0 ? $booking_id : null;
    }

    private static function values(string $post_id): array
    {
        return [
            'prints' => (string) (get_field('lumiboo_prints', $post_id, false) ?: ''),
            'studio' => (int) get_field('lumiboo_has_studio_option', $post_id, false),
        ];
    }

    private static function stateLabel(int $state): string
    {
        return $state === 1 ? __('activée', 'theme_base') : __('désactivée', 'theme_base');
    }
}
