<?php

namespace Theme_base;

class AcfTemplate
{
    // Returns safe HTML. Do not wrap the result in esc_html().
    public static function render(string $template, string ...$args): string
    {
        $trp_active = function_exists('trp_translate');
        $source     = $template;

        if ($trp_active) {
            $translated = trp_translate($template, null, false);
            if (is_string($translated) && trim($translated) !== '') {
                $source = $translated;
            }
        }

        $html = self::interpolate($source, $args);

        if ($html === null) {
            $html = self::interpolate($template, $args);
        }

        if ($html === null) {
            $html = esc_html($template);
        }

        if ($trp_active) {
            return '<span data-no-translation>' . $html . '</span>';
        }

        return $html;
    }

    /**
     * @param string[] $args
     */
    private static function interpolate(string $template, array $args): ?string
    {
        $escaped_template = esc_html($template);
        $escaped_args     = array_map('esc_html', $args);

        if (! self::hasPlaceholder($template)) {
            $suffix = $escaped_args !== [] ? ' ' . implode(' ', $escaped_args) : '';

            return $escaped_template . $suffix;
        }

        if (! self::placeholdersAreSafe($template, count($args))) {
            return null;
        }

        try {
            $formatted = vsprintf($escaped_template, $escaped_args);
        } catch (\Throwable $e) {
            return null;
        }

        return is_string($formatted) ? $formatted : null;
    }

    private static function hasPlaceholder(string $template): bool
    {
        return (bool) preg_match('/%(?:\d+\$)?s/', $template);
    }

    private static function placeholdersAreSafe(string $template, int $argc): bool
    {
        $stripped = preg_replace('/%%|%(?:\d+\$)?s/', '', $template);

        if (! is_string($stripped) || str_contains($stripped, '%')) {
            return false;
        }

        return preg_match_all('/%(?:\d+\$)?s/', $template) === $argc;
    }
}
