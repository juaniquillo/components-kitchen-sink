<?php

declare(strict_types=1);

function applicationThemesPath(string $key): string
{
    return resource_path('views/backend-design-system/'.$key);
}

/**
 * @return array<int, string>
 */
function applicationThemeFiles(string $key): array
{
    return glob(applicationThemesPath($key).'/*.blade.php') ?: [];
}

function applicationThemeUtility(string $token): string
{
    $utility = str_contains($token, ':') ? substr($token, strrpos($token, ':') + 1) : $token;

    // bg-sky-400/10 is still a colour; the opacity suffix is not part of
    // the utility name.
    return preg_replace('#/\d+$#', '', $utility) ?? $utility;
}

/**
 * @return array<int, string>
 */
function applicationThemeColors(string $classes): array
{
    $tokens = [];

    $subject = trim($classes);

    if ($subject === '') {
        return [];
    }

    foreach (preg_split('/\s+/', $subject) as $token) {
        $utility = applicationThemeUtility($token);

        if (preg_match('/^(bg|text|border|placeholder|ring|divide|outline|decoration|accent|caret|fill|stroke)-(white|black|transparent|current|[a-z]+-\d{2,3})$/', $utility) === 1) {
            $tokens[] = $utility;
        }
    }

    return $tokens;
}

it('registers every application-owned design', function () {
    // The bundled designs are the package's contract. The app adds its own
    // designs through make-theme and owns the rule that they pair colours
    // with dark counterparts.
    $designs = config('backend-design-system.designs');

    expect(array_column($designs, 'label', ''))->toContain('Soft', 'Classic');

    foreach (['soft', 'classic'] as $key) {
        $definition = $designs[$key];

        expect($definition)->toBeArray()
            ->and($definition['path'])->toBe('views/backend-design-system/'.$key);

        if ($definition['dark'] === 'adaptive') {
            foreach (applicationThemeFiles($key) as $file) {
                $variants = (array) include $file;

                foreach ($variants as $name => $classes) {
                    if (applicationThemeColors((string) $classes) !== []) {
                        expect(str_contains((string) $classes, 'dark:'))->toBeTrue(basename($file).' / '.$name);
                    }
                }
            }
        }
    }
});

it('keeps every application theme complete against its bundled source', function () {
    $designs = config('backend-design-system.designs');

    $expected = array_map(
        fn (string $file): string => basename($file),
        glob(base_path('vendor/juaniquillo/backend-design-system/resources/views/backend-design-system/base-dual/*.blade.php')) ?: []
    );

    // App-owned groups the package does not ship: the dashboard charts
    // resolve them through the design manager and fall back to
    // currentColor when a design has none.
    $expected[] = 'chart.blade.php';

    foreach (['soft', 'classic'] as $key) {
        $actual = array_map(fn (string $file): string => basename($file), applicationThemeFiles($key));

        sort($expected);
        sort($actual);

        expect($actual)->toBe($expected);
    }
});

it('lines card footers up within a shared row', function () {
    // The container is a full-height column and the footer absorbs the
    // slack, so cards sharing a grid row end on the same line.
    foreach (['soft', 'classic'] as $key) {
        $card = (array) include applicationThemesPath($key).'/card.blade.php';

        expect($card['container'])
            ->toContain('flex-col')
            ->toContain('h-full')
            ->and($card['body'])->toContain('my-auto')
            ->and($card['footer'])->toContain('mt-auto');
    }
});

it('gives headings a ladder with display H1s and quiet kickers', function () {
    // Display H1/H2 carry the page, H3/H4 title cards, H5/H6 label.
    foreach (['soft', 'classic'] as $key) {
        $heading = (array) include applicationThemesPath($key).'/heading.blade.php';

        expect($heading['h1'])
            ->toContain('text-4xl')
            ->toContain('lg:text-5xl')
            ->toContain('tracking-tight')
            ->and($heading['h2'])->toContain('lg:text-3xl')
            ->and($heading['h3'])->toContain('text-lg')
            ->and($heading['h5'])->toContain('uppercase')
            ->and($heading['h6'])->toContain('text-xs');
    }
});

it('gives type a shared voice', function () {
    $type = (array) include resource_path('views/_themes/tailwind/type.blade.php');

    expect($type)->toHaveKeys(['eyebrow', 'lead', 'price', 'wordmark', 'client', 'logo-meridian', 'logo-foundry', 'logo-northloop', 'logo-copperline', 'client-meridian', 'client-foundry', 'client-northloop', 'client-copperline', 'figure'])
        ->and($type['eyebrow'])->toContain('uppercase');
});

it('gives both designs a chart and a stat theme', function () {
    foreach (['soft', 'classic'] as $key) {
        $stat = (array) include applicationThemesPath($key).'/stat.blade.php';

        expect($stat)->toHaveKeys(['value', 'label', 'delta', 'delta-up', 'delta-down', 'delta-flat'])
            ->and($stat['value'])->toContain('font-bold');
    }
});
