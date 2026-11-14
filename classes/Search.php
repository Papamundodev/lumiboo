<?php

namespace Theme_base;

class Search
{
    public static function register(): void
    {
        add_action('pre_get_posts', [self::class, 'excludeHiddenProducts']);
    }

    public static function excludeHiddenProducts(\WP_Query $query): void
    {
        if (is_admin() || ! $query->is_main_query() || ! $query->is_search()) {
            return;
        }

        $tax_query = (array) $query->get('tax_query');
        $tax_query[] = [
            'taxonomy' => 'product_visibility',
            'field'    => 'name',
            'terms'    => ['exclude-from-search'],
            'operator' => 'NOT IN',
        ];
        $query->set('tax_query', $tax_query);

        $sold_individually_id = (int) get_option('yith_wapo_sold_individually_product_id');
        if ($sold_individually_id) {
            $query->set('post__not_in', array_merge((array) $query->get('post__not_in'), [$sold_individually_id]));
        }
    }
}
