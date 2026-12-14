<?php

namespace Theme_base;

class OrderSummary
{
    /**
     * @return array<int, array{label: string, value: string, price: float|null}>
     */
    public static function lines(array $cart_item): array
    {
        $product_id = (int) ($cart_item['product_id'] ?? 0);
        $product    = ($cart_item['data'] ?? null) instanceof \WC_Product
            ? $cart_item['data']
            : ($product_id > 0 ? wc_get_product($product_id) : null);
        $workflow   = Family::forProduct($product_id);
        $addons     = self::addons($cart_item);
        $lines      = [];
        $formula_id = WapoAddons::id(WapoAddons::FORMULA);
        $studio_id  = WapoAddons::id(WapoAddons::STUDIO_OPTION);
        $point_id   = WapoAddons::id(WapoAddons::PICKUP_POINT);
        $canton_id  = WapoAddons::id(WapoAddons::CANTON);

        if ($product instanceof \WC_Product) {
            $addons_total = array_sum(array_column($addons, 'price'));
            $line_total   = (float) ($cart_item['line_subtotal'] ?? 0);

            $lines[] = [
                'label' => __('Lumiboo', 'theme_base'),
                'value' => $product->get_name(),
                'price' => max(0.0, $line_total - $addons_total),
            ];
        }

        if (($workflow === Family::PREMIUM || $workflow === null) && isset($addons[$formula_id])) {
            $lines[] = self::line(__('Formule', 'theme_base'), $addons[$formula_id]);
        }

        if ($workflow === Family::STUDIO) {
            $lines[] = isset($addons[$studio_id])
                ? self::line(__('Options', 'theme_base'), $addons[$studio_id])
                : ['label' => __('Options', 'theme_base'), 'value' => __('Non', 'theme_base'), 'price' => null];
        } elseif (isset($addons[$studio_id])) {
            $lines[] = self::line(__('Options', 'theme_base'), $addons[$studio_id]);
        }

        $date = self::startDate($cart_item);

        if ($date !== '') {
            $lines[] = ['label' => __('Date de l’événement', 'theme_base'), 'value' => $date, 'price' => null];
        }

        $mode      = $addons[WapoAddons::id(WapoAddons::MODE)] ?? null;
        $mode_name = $mode !== null ? Delivery::modeFromOption($mode['option_id']) : '';

        if ($mode_name === Delivery::DELIVERY) {
            $lines[] = ['label' => __('Mode de retrait', 'theme_base'), 'value' => __('Livraison', 'theme_base'), 'price' => $mode['price']];

            if (isset($addons[$canton_id])) {
                $lines[] = self::line(__('Canton de livraison', 'theme_base'), $addons[$canton_id], false);
            }
        }

        if ($mode_name === Delivery::PICKUP) {
            $lines[] = ['label' => __('Mode de retrait', 'theme_base'), 'value' => __('Relais', 'theme_base'), 'price' => null];

            if (isset($addons[$point_id])) {
                $lines[] = self::line(__('Point relais', 'theme_base'), $addons[$point_id], false);
            }
        }

        return $lines;
    }

    private static function line(string $label, array $addon, bool $with_price = true): array
    {
        return [
            'label' => $label,
            'value' => $addon['label'],
            'price' => $with_price ? $addon['price'] : null,
        ];
    }

    private static function startDate(array $cart_item): string
    {
        $from = $cart_item['yith_booking_data']['from'] ?? null;

        if (empty($from) || ! function_exists('yith_wcbk_date')) {
            return '';
        }

        return yith_wcbk_date((int) $from);
    }

    /**
     * @return array<int, array{option_id: int, label: string, price: float}>
     */
    private static function addons(array $cart_item): array
    {
        if (empty($cart_item['yith_wapo_options']) || ! class_exists('YITH_WAPO') || ! function_exists('yith_wapo_get_option_info')) {
            return [];
        }

        $out = [];

        foreach ((array) $cart_item['yith_wapo_options'] as $group) {
            foreach ((array) $group as $key => $value) {
                if ($key === '' || $value === '') {
                    continue;
                }

                $ids       = \YITH_WAPO::get_instance()->split_addon_and_option_ids($key, is_array($value) ? ($value[0] ?? '') : $value);
                $addon_id  = (int) $ids['addon_id'];
                $option_id = $ids['option_id'];

                if (! is_numeric($option_id)) {
                    continue;
                }

                $info  = yith_wapo_get_option_info($addon_id, (int) $option_id);
                $sale  = (string) ($info['price_sale'] ?? '');
                $price = ($info['price_method'] ?? '') === 'increase' && ($info['price_type'] ?? '') === 'fixed'
                    ? (float) ($sale !== '' ? $sale : ($info['price'] ?? 0))
                    : 0.0;

                $description = $addon_id === WapoAddons::id(WapoAddons::STUDIO_OPTION) && isset($info['addon'])
                    ? trim((string) $info['addon']->get_option('description', (int) $option_id))
                    : '';

                $out[$addon_id] = [
                    'option_id' => (int) $option_id,
                    'label'     => $description !== '' ? $description : trim((string) ($info['label'] ?? '')),
                    'price'     => $price,
                ];
            }
        }

        return $out;
    }
}
