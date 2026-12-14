<?php

namespace Theme_base;

/**
 * IDs of the YITH Product Add-ons (wp_yith_wapo_addons) read by the theme,
 * configured in Lumiboo → « Lumiboo — IDs YITH Add-ons ».
 *
 * Options are matched by position: the formula and mode options must keep
 * their order in YITH.
 */
class WapoAddons
{
    public const FORMULA       = 'formula';
    public const STUDIO_OPTION = 'studio_option';
    public const MODE          = 'mode';
    public const PICKUP_POINT  = 'pickup_point';
    public const CANTON        = 'canton';

    // Expected YITH type and option count (null = any).
    private const EXPECTED = [
        self::FORMULA       => ['radio', 3],
        self::STUDIO_OPTION => ['checkbox', null],
        self::MODE          => ['checkbox', 2],
        self::PICKUP_POINT  => ['select', null],
        self::CANTON        => ['select', null],
    ];

    private const DEFAULTS = [
        self::FORMULA       => 1,
        self::STUDIO_OPTION => 2,
        self::MODE          => 10,
        self::PICKUP_POINT  => 7,
        self::CANTON        => 9,
    ];

    private const LABELS = [
        self::FORMULA       => 'Formule Premium',
        self::STUDIO_OPTION => 'Option Studio',
        self::MODE          => 'Mode livraison / retrait',
        self::PICKUP_POINT  => 'Point de retrait',
        self::CANTON        => 'Canton de livraison',
    ];

    private static array $ids = [];

    public static function register(): void
    {
        foreach (array_keys(self::EXPECTED) as $role) {
            add_filter('acf/validate_value/name=' . self::fieldName($role), static function ($valid, $value) use ($role) {
                if ($valid !== true || $value === '' || $value === null) {
                    return $valid;
                }

                return self::problem($role, (int) $value) ?? true;
            }, 10, 2);
        }

        add_action('admin_notices', [self::class, 'renderAdminNotice']);
    }

    public static function id(string $role): int
    {
        if (! isset(self::EXPECTED[$role])) {
            return 0;
        }

        if (! isset(self::$ids[$role])) {
            $value = function_exists('get_field')
                ? (int) get_field(self::fieldName($role), 'option')
                : 0;

            self::$ids[$role] = $value > 0 ? $value : self::DEFAULTS[$role];
        }

        return self::$ids[$role];
    }

    public static function renderAdminNotice(): void
    {
        if (! current_user_can('manage_options')) {
            return;
        }

        $problems = [];

        foreach (array_keys(self::EXPECTED) as $role) {
            $problem = self::problem($role, self::id($role));

            if ($problem !== null) {
                $problems[] = self::LABELS[$role] . ' : ' . $problem;
            }
        }

        if ($problems === []) {
            return;
        }

        $url = admin_url('admin.php?page=lumiboo-settings');

        echo '<div class="notice notice-warning"><p><strong>'
            . esc_html__('Lumiboo — IDs YITH Add-ons à vérifier', 'theme_base')
            . '</strong> (<a href="' . esc_url($url) . '">' . esc_html__('Lumiboo → Réglages', 'theme_base') . '</a>)</p><ul>';

        foreach ($problems as $problem) {
            echo '<li>' . esc_html($problem) . '</li>';
        }

        echo '</ul></div>';
    }

    private static function problem(string $role, int $id): ?string
    {
        if ($id <= 0) {
            return __('ID non renseigné.', 'theme_base');
        }

        if (! function_exists('yith_wapo_instance_class')) {
            return null;
        }

        $addon = yith_wapo_instance_class('YITH_WAPO_Addon', ['id' => $id]);

        if (! is_object($addon) || (int) $addon->id !== $id) {
            return sprintf(__('aucun add-on YITH avec l’ID %d.', 'theme_base'), $id);
        }

        [$type, $count] = self::EXPECTED[$role];

        if ((string) $addon->type !== $type) {
            return sprintf(__('l’add-on %1$d est de type « %2$s », type attendu « %3$s ».', 'theme_base'), $id, (string) $addon->type, $type);
        }

        $options = count((array) ($addon->options['label'] ?? []));

        if ($count !== null && $options !== $count) {
            return sprintf(__('l’add-on %1$d a %2$d options, %3$d attendues.', 'theme_base'), $id, $options, $count);
        }

        return null;
    }

    private static function fieldName(string $role): string
    {
        return 'lumiboo_wapo_' . $role . '_id';
    }
}
