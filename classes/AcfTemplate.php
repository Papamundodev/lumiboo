<?php

namespace Theme_base;

class AcfTemplate
{
    // Returns safe HTML. Do not wrap the result in esc_html().
    public static function render(string $template, string ...$args): string
    {
        return self::output($template, $args, null);
    }

    // Returns safe HTML. Uses $emptySuffix when the template has no placeholders.
    public static function renderEmptySuffix(string $template, string $emptySuffix, string ...$args): string
    {
        return self::output($template, $args, $emptySuffix);
    }

    // Plain translated text, without a TranslatePress wrapper.
    public static function translatePlain(string $text): string
    {
        if (! function_exists('trp_translate')) {
            return $text;
        }

        $translated = trp_translate($text, null, false);

        return is_string($translated) && trim($translated) !== '' ? $translated : $text;
    }

    /**
     * @param string[] $args
     */
    private static function output(string $template, array $args, ?string $emptySuffix): string
    {
        $trp_active = function_exists('trp_translate');
        $source     = $trp_active ? self::translatePlain($template) : $template;
        $html       = self::interpolate($source, $template, $args, $emptySuffix, $trp_active);

        if ($html === null) {
            $html = self::interpolate($template, $template, $args, $emptySuffix, false);
        }

        if ($html === null) {
            $html = self::fallbackHtml($template, $args, $emptySuffix);
        }

        if ($trp_active) {
            return '<span data-no-translation>' . $html . '</span>';
        }

        return $html;
    }

    /**
     * @param string[] $args
     */
    private static function interpolate(string $source, string $original, array $args, ?string $emptySuffix, bool $translateSuffix): ?string
    {
        if (! self::hasPlaceholder($original)) {
            if ($emptySuffix !== null) {
                $suffix_source = $translateSuffix ? self::translatePlain($emptySuffix) : $emptySuffix;
                $suffix_html   = self::format(trim($suffix_source), $args);

                if ($suffix_html === null) {
                    $suffix_html = self::format(trim($emptySuffix), $args);
                }

                return $suffix_html === null ? null : esc_html(rtrim($source)) . ' ' . $suffix_html;
            }

            $escaped_args = array_map('esc_html', $args);
            $suffix       = $escaped_args !== [] ? ' ' . implode(' ', $escaped_args) : '';

            return esc_html($source) . $suffix;
        }

        return self::format($source, $args);
    }

    /**
     * @param string[] $args
     */
    private static function format(string $template, array $args): ?string
    {
        if (! self::placeholdersAreSafe($template, count($args))) {
            return null;
        }

        try {
            $formatted = vsprintf(esc_html($template), array_map('esc_html', $args));
        } catch (\Throwable $e) {
            return null;
        }

        return is_string($formatted) ? $formatted : null;
    }

    /**
     * @param string[] $args
     */
    private static function fallbackHtml(string $template, array $args, ?string $emptySuffix): string
    {
        $html = self::interpolate($template, $template, $args, $emptySuffix, false);

        return $html ?? esc_html($template);
    }

    private static function hasPlaceholder(string $template): bool
    {
        return (bool) preg_match('/%(?:\d+\$)?s/', $template);
    }

    private static function placeholdersAreSafe(string $template, int $argc): bool
    {
        if ($argc < 1) {
            return false;
        }

        $stripped = preg_replace('/%%|%(?:\d+\$)?s/', '', $template);

        if (! is_string($stripped) || str_contains($stripped, '%')) {
            return false;
        }

        preg_match_all('/%(?:(\d+)\$)?s/', $template, $matches, PREG_SET_ORDER);

        if ($matches === []) {
            return false;
        }

        $positional = false;
        $sequential = false;
        $seen       = [];

        foreach ($matches as $match) {
            if (($match[1] ?? '') !== '') {
                $positional = true;
                $index      = (int) $match[1];

                if ($index < 1 || $index > $argc) {
                    return false;
                }

                $seen[$index] = true;
            } else {
                $sequential = true;
            }
        }

        if ($positional && $sequential) {
            return false;
        }

        if ($sequential) {
            return count($matches) === $argc;
        }

        for ($i = 1; $i <= $argc; $i++) {
            if (empty($seen[$i])) {
                return false;
            }
        }

        return true;
    }
}
