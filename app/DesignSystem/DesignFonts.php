<?php

declare(strict_types=1);

namespace App\DesignSystem;

/**
 * The typeface a design speaks with.
 *
 * A design owns its fonts in an optional font.blade.php next to its theme
 * files, so the showcase reads as a different brand per design. A design
 * without one keeps the base tokens: type is a design decision with a
 * default, not a package requirement.
 */
final class DesignFonts
{
    /**
     * @var array{sans: string, display: string, links: array<int, string>}
     */
    private const DEFAULT = [
        'sans' => "'Instrument Sans', ui-sans-serif, system-ui, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji'",
        'display' => "'Sora', 'Instrument Sans', ui-sans-serif, system-ui, sans-serif",
        'links' => [],
    ];

    /**
     * @return array{sans: string, display: string, links: array<int, string>}
     */
    public static function for(?string $key): array
    {
        $path = self::path($key);

        if ($path === null) {
            return self::DEFAULT;
        }

        /** @var array<string, mixed> $fonts */
        $fonts = (array) include $path;

        $links = [];

        foreach ($fonts as $name => $value) {
            if (str_starts_with((string) $name, 'link-') && is_string($value) && $value !== '') {
                $links[] = $value;
            }
        }

        return [
            'sans' => (string) ($fonts['sans'] ?? self::DEFAULT['sans']),
            'display' => (string) ($fonts['display'] ?? self::DEFAULT['display']),
            'links' => $links,
        ];
    }

    /**
     * The Bunny stylesheet links this design needs, empty for the default.
     *
     * @return array<int, string>
     */
    public static function links(?string $key): array
    {
        return self::for($key)['links'];
    }

    /**
     * The class that scopes the design's font variables. Designs without
     * an override get nothing, so they inherit the base tokens untouched.
     */
    public static function scope(?string $key): string
    {
        return self::path($key) === null ? '' : 'design-'.$key;
    }

    private static function path(?string $key): ?string
    {
        if ($key === null || $key === '') {
            return null;
        }

        $path = resource_path('views/backend-design-system/'.$key.'/font.blade.php');

        return is_file($path) ? $path : null;
    }
}
