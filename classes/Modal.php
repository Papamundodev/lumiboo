<?php

namespace Theme_base;

/**
 * Add a modal:
 * 1. ACF (BO): create an Image, WYSIWYG, or Group field (on post/product or Options) with a slug.
 * 2. Trigger:
 *    - Shortcode: `[modal_trigger id="my_slug" label="..."]`
 *    - PHP: `$id = Modal::use('my_slug', $post_id, 'partials/custom-partial');`
 *      then `<button type="button" class="modal-trigger" data-modal-open="<?= esc_attr($id); ?>">...</button>`.
 */
class Modal
{
    private static array $slugs = [];

    private static array $queued = [];

    private static array $rendered = [];

    public static function register(): void
    {
        add_shortcode('modal_trigger', [self::class, 'renderTrigger']);
        add_filter('yith_wapo_get_addon_text_content_settings', [self::class, 'processWapoShortcodes']);
        add_filter('wp_kses_allowed_html', [self::class, 'allowModalTriggerAttributes'], 10, 2);
        add_action('wp_footer', [self::class, 'renderQueuedModals']);
    }

    public static function add(string $slug): void
    {
        $slug = sanitize_key($slug);
        if ($slug === '' || in_array($slug, self::$slugs, true)) {
            return;
        }

        self::$slugs[] = $slug;
    }

    public static function use(string $slug, int|string|null $post_id = null, ?string $partial = null): string
    {
        $slug = sanitize_key($slug);
        if ($slug === '' || ! function_exists('get_field_object')) {
            return '';
        }

        [$field, $source] = self::resolveField($slug, $post_id);
        if ($field === null) {
            return '';
        }

        $modal_id = is_int($source) && $post_id !== null ? $slug . '-' . $source : $slug;

        if (! isset(self::$queued[$modal_id])) {
            self::$queued[$modal_id] = self::buildArgs($modal_id, $field, $partial);
        }

        return $modal_id;
    }

    public static function renderTrigger(array $atts = []): string
    {
        $atts = shortcode_atts([
            'id'      => '',
            'label'   => '',
            'class'   => 'modal-trigger',
            'partial' => '',
        ], $atts, 'modal_trigger');

        $id      = sanitize_html_class((string) $atts['id']);
        $label   = trim((string) $atts['label']);
        $partial = trim((string) $atts['partial']) ?: null;

        if ($id === '' || $label === '') {
            return '';
        }

        $modal_id = self::use($id, null, $partial) ?: $id;

        return sprintf(
            '<button type="button" class="%s" data-modal-open="%s" aria-haspopup="dialog" aria-controls="%s">%s</button>',
            esc_attr((string) $atts['class']),
            esc_attr($modal_id),
            esc_attr($modal_id),
            esc_html($label)
        );
    }

    public static function processWapoShortcodes($value)
    {
        if ((is_admin() && ! wp_doing_ajax()) || ! is_string($value) || ! str_contains($value, '[modal_trigger')) {
            return $value;
        }

        return do_shortcode($value);
    }

    public static function allowModalTriggerAttributes(array $tags, $context): array
    {
        if ($context !== 'post') {
            return $tags;
        }

        $tags['button'] = array_merge($tags['button'] ?? [], [
            'type'            => true,
            'class'           => true,
            'data-modal-open' => true,
            'aria-haspopup'   => true,
            'aria-controls'   => true,
        ]);

        return $tags;
    }

    public static function render(array $args): void
    {
        $id = isset($args['id']) ? sanitize_html_class((string) $args['id']) : '';

        if ($id === '' || isset(self::$rendered[$id])) {
            return;
        }

        self::$rendered[$id] = true;
        $args['id']          = $id;

        get_template_part('partials/modal', null, $args);
    }

    public static function renderQueuedModals(): void
    {
        foreach (self::$slugs as $slug) {
            self::use($slug);
        }

        foreach (self::$queued as $args) {
            self::render($args);
        }
    }

    private static function resolveField(string $slug, int|string|null $post_id): array
    {
        $sources = [];

        if ($post_id !== null && $post_id !== '') {
            $sources[] = $post_id;
        } else {
            $object = get_queried_object();
            if ($object instanceof \WP_Post) {
                $sources[] = $object->ID;
            }
        }

        if (! in_array('option', $sources, true)) {
            $sources[] = 'option';
        }

        foreach ($sources as $source) {
            $field = get_field_object($slug, $source);
            if (is_array($field) && Base::has_content($field['value'] ?? null)) {
                return [$field, $source];
            }
        }

        return [null, null];
    }

    private static function buildArgs(string $modal_id, array $field, ?string $partial): array
    {
        $field_type = (string) ($field['type'] ?? '');
        $value      = $field['value'] ?? null;

        if ($partial !== null && $partial !== '') {
            return [
                'id'      => $modal_id,
                'label'   => (string) ($field['label'] ?? ''),
                'type'    => $field_type,
                'partial' => $partial,
                'data'    => $value,
            ];
        }

        $type = $field_type === 'image' ? 'image' : 'wysiwyg';

        return [
            'id'      => $modal_id,
            'label'   => (string) ($field['label'] ?? ''),
            'type'    => $type,
            'image'   => $type === 'image' ? $value : null,
            'content' => $type === 'wysiwyg' && is_string($value) ? $value : '',
        ];
    }
}
