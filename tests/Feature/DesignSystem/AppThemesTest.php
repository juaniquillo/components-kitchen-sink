<?php

declare(strict_types=1);

use App\DesignSystem\DesignFonts;
use Juaniquillo\BackendDesignSystem\Components\Badge;
use Juaniquillo\BackendDesignSystem\Components\Button;
use Juaniquillo\BackendDesignSystem\Components\Card;
use Juaniquillo\BackendDesignSystem\Components\Dialog;
use Juaniquillo\BackendDesignSystem\Components\Heading;
use Juaniquillo\BackendDesignSystem\Designs\Design;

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

    expect(array_column($designs, 'label', ''))->toContain('Soft', 'Classic', 'Grove');

    foreach (['soft', 'classic', 'grove', 'signal'] as $key) {
        $definition = $designs[$key];

        expect($definition)->toBeArray()
            ->and($definition['path'])->toBe('views/backend-design-system/'.$key);

        if ($definition['dark'] === 'adaptive') {
            foreach (applicationThemeFiles($key) as $file) {
                $variants = (array) include $file;

                foreach ($variants as $name => $classes) {
                    if (! is_string($classes)) {
                        continue;
                    }

                    if (applicationThemeColors($classes) !== []) {
                        expect(str_contains($classes, 'dark:'))->toBeTrue(basename($file).' / '.$name);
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
    $expected[] = 'font.blade.php';

    foreach (['soft', 'classic', 'grove', 'signal'] as $key) {
        $actual = array_map(fn (string $file): string => basename($file), applicationThemeFiles($key));

        sort($expected);
        sort($actual);

        expect($actual)->toBe($expected);
    }
});

it('lines card footers up within a shared row', function () {
    // The container is a full-height column and the footer absorbs the
    // slack, so cards sharing a grid row end on the same line.
    foreach (['soft', 'classic', 'grove', 'signal'] as $key) {
        $card = (array) include applicationThemesPath($key).'/card.blade.php';

        expect($card['container'])
            ->toContain('flex-col')
            ->toContain('h-full')
            ->and($card['body'])->toContain('my-auto')
            ->and($card['footer'])->toContain('mt-auto');
    }
});

it('gives grove its own radius scale', function () {
    $radius = (array) include applicationThemesPath('grove').'/radius.blade.php';

    expect($radius)->toBe([
        'none' => 'rounded-none',
        'sm' => 'rounded-lg',
        'md' => 'rounded-2xl',
        'lg' => 'rounded-3xl',
        'full' => 'rounded-full',
    ]);

    // Corners come from the group; the card container must not hardcode
    // its own, or the scale would drift from the shared source.
    $card = (array) include applicationThemesPath('grove').'/card.blade.php';

    expect($card['container'])->not->toContain('rounded');
});

it('applies the grove radius scale to cards and buttons', function () {
    config(['backend-design-system.default' => 'grove']);
    app()->forgetInstance(Design::class);

    $design = app(Design::class);

    $card = (string) Card::make($design)->title('Card')->body('Body')->toHtml();
    $button = (string) Button::make($design)->label('Save')->toHtml();

    expect($card)->toContain('rounded-2xl')
        ->and($button)->toContain('rounded-2xl');
});

it('gives signal a tighter radius scale', function () {
    $radius = (array) include applicationThemesPath('signal').'/radius.blade.php';

    expect($radius)->toBe([
        'none' => 'rounded-none',
        'sm' => 'rounded-md',
        'md' => 'rounded-xl',
        'lg' => 'rounded-2xl',
        'full' => 'rounded-full',
    ]);

    // Corners come from the group; the card container must not hardcode
    // its own, or the scale would drift from the shared source.
    $card = (array) include applicationThemesPath('signal').'/card.blade.php';

    expect($card['container'])->not->toContain('rounded');
});

it('applies the signal radius scale to cards and buttons', function () {
    config(['backend-design-system.default' => 'signal']);
    app()->forgetInstance(Design::class);

    $design = app(Design::class);

    $card = (string) Card::make($design)->title('Card')->body('Body')->toHtml();
    $button = (string) Button::make($design)->label('Save')->toHtml();

    expect($card)->toContain('rounded-xl')
        ->and($button)->toContain('rounded-xl');
});

it('keeps signal to its meanings plus neutrals', function () {
    // Two semantic hues carry meaning (blue for traffic and selection,
    // emerald for money), amber flags problems below threshold, red is
    // failure. Everything else is zinc, ink or a hairline. A decorative
    // fourth hue fails here rather than quietly shipping.
    $allowed = ['zinc', 'blue', 'emerald', 'amber', 'red', 'white', 'black', 'transparent', 'current'];

    foreach (applicationThemeFiles('signal') as $file) {
        $variants = (array) include $file;

        foreach ($variants as $name => $classes) {
            if (! is_string($classes)) {
                continue;
            }

            foreach (applicationThemeColors($classes) as $token) {
                $parts = explode('-', $token);
                $family = count($parts) >= 3 ? $parts[count($parts) - 2] : $parts[1];

                expect($family)->toBeIn($allowed, basename($file).' / '.$name.' / '.$token);
            }
        }
    }
});

it('gives each design its own families with a default', function () {
    $default = DesignFonts::for(null);

    expect($default['sans'])->toContain('Instrument Sans')
        ->and($default['display'])->toContain('Sora')
        ->and($default['links'])->toBe([])
        ->and(DesignFonts::scope(null))->toBe('');

    foreach (['soft', 'classic', 'grove', 'signal'] as $key) {
        $fonts = DesignFonts::for($key);

        expect(DesignFonts::scope($key))->toBe('design-'.$key)
            ->and($fonts['links'])->not->toBe([]);
    }

    // A bundled design ships no font file, so it keeps the default pair.
    expect(DesignFonts::for('base-dual')['display'])->toBe($default['display'])
        ->and(DesignFonts::scope('base-dual'))->toBe('');
});

it('rebrands the gallery type per design', function () {
    // The default must be read before another route pins the config; a
    // request resolves a design by setting the default for its own life.
    $base = $this->get('/design-system')->assertOk()->getContent();

    expect($base)->not->toContain('family=space-grotesk');

    $signal = $this->get('/design-system/signal')->assertOk()->getContent();

    expect($signal)
        ->toContain('design-signal')
        ->toContain('family=space-grotesk:500,600,700')
        ->toContain('family=inter-tight:400,500,600');
});

it('paints signal alerts as flat fills without a border', function () {
    // The warning set the treatment: colour alone carries the meaning, so
    // every variant is a solid fill with dark ink and no hairline.
    $alert = (array) include applicationThemesPath('signal').'/alert.blade.php';

    foreach (['info', 'success', 'warning', 'danger'] as $variant) {
        expect($alert[$variant])
            ->not->toContain('border')
            ->toContain('bg-[')
            ->toContain('text-[')
            ->toContain('dark:bg-[');
    }
});

it('paints signal badges as flat chips in the alert colours', function () {
    // Badges follow the alerts at a lighter whisper: flat fills, one ink,
    // no border, and the alert's own dark fill so a success chip and a
    // success alert always read as the same meaning.
    $badge = (array) include applicationThemesPath('signal').'/badge.blade.php';

    foreach (['default', 'success', 'info', 'warning', 'danger'] as $variant) {
        expect($badge[$variant])
            ->not->toContain('border')
            ->toContain('bg-[')
            ->toContain('text-[')
            ->toContain('dark:bg-[');
    }

    expect($badge['success'])->toContain('text-[#064e3b]')->toContain('dark:bg-[#6ee7b7]')
        ->and($badge['info'])->toContain('text-[#1e3a8a]')->toContain('dark:bg-[#93c5fd]')
        ->and($badge['warning'])->toContain('text-[#433700]')->toContain('dark:bg-[#f5b454]')
        ->and($badge['danger'])->toContain('text-[#7f1d1d]')->toContain('dark:bg-[#fca5a5]');
});

it('paints the brand marks from shared CSS classes', function () {
    $brand = (array) include resource_path('views/_themes/tailwind/brand.blade.php');
    $site = (array) include resource_path('views/_themes/tailwind/site.blade.php');
    $type = (array) include resource_path('views/_themes/tailwind/type.blade.php');

    // The masks live in shared.css with relative URLs so Vite owns the
    // files; a theme string that inlines an absolute mask would bypass it.
    expect($brand['mark'])->toContain('mark-brand')->not->toContain('mask:url')
        ->and($site['mark'])->toContain('mark-site')->not->toContain('mask:url');

    foreach (['meridian', 'foundry', 'northloop', 'copperline'] as $logo) {
        expect($type['logo-'.$logo])
            ->toContain('mark-'.$logo)
            ->not->toContain('mask:url');
    }
});

it('gives headings a ladder with display H1s and quiet kickers', function () {
    // Display H1/H2 carry the page, H3/H4 title cards, H5/H6 label.
    foreach (['soft', 'classic', 'grove', 'signal'] as $key) {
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
    foreach (['soft', 'classic', 'grove', 'signal'] as $key) {
        $stat = (array) include applicationThemesPath($key).'/stat.blade.php';

        expect($stat)->toHaveKeys(['value', 'label', 'delta', 'delta-up', 'delta-down', 'delta-flat'])
            ->and($stat['value'])->toContain('text-2xl');
    }
});

it('gives every application design a weight and shadow scale', function () {
    foreach (['soft', 'classic', 'grove', 'signal'] as $key) {
        $weight = (array) include applicationThemesPath($key).'/weight.blade.php';
        $shadow = (array) include applicationThemesPath($key).'/shadow.blade.php';

        expect(array_keys($weight))->toBe(['normal', 'medium', 'semibold', 'bold'])
            ->and(array_keys($shadow))->toBe(['none', 'sm', 'md', 'lg', 'xl']);
    }

    // Signal never reaches 700, so its bold step is the semibold class.
    expect((array) include applicationThemesPath('signal').'/weight.blade.php')
        ->toMatchArray(['semibold' => 'font-semibold', 'bold' => 'font-semibold']);
});

it('leaves weight and elevation to their shared scales', function () {
    // A component theme that hardcodes a font weight or a shadow would
    // quietly beat the scale through Tailwind's CSS order.
    foreach (['soft', 'classic', 'grove', 'signal'] as $key) {
        foreach (['heading', 'card', 'dialog', 'badge', 'label', 'stat'] as $file) {
            $variants = (array) include applicationThemesPath($key).'/'.$file.'.blade.php';

            foreach ($variants as $name => $classes) {
                expect($classes)
                    ->not->toMatch('/\bfont-(?:normal|medium|semibold|bold)\b/', $file.' / '.$name)
                    ->not->toMatch('/\bshadow-(?:none|sm|md|lg|xl)\b/', $file.' / '.$name);
            }
        }
    }
});

it('paints cards, dialogs and headings from the shared scales', function () {
    config(['backend-design-system.default' => 'classic']);
    app()->forgetInstance(Design::class);

    $design = app(Design::class);

    $card = (string) Card::make($design)->title('Card')->body('Body')->toHtml();
    $dialog = (string) Dialog::make($design)->title('Dialog')->body('Body')->toHtml();
    $heading = (string) Heading::make($design)->text('Title')->level(3)->toHtml();
    $badge = (string) Badge::make($design)->label('Live')->toHtml();

    expect($card)->toContain('shadow-sm')->toContain('font-bold')
        ->and($dialog)->toContain('shadow-lg')
        ->and($heading)->toContain('font-bold')
        ->and($badge)->toContain('font-medium');
});

it('keeps signal on semibold at its heaviest', function () {
    config(['backend-design-system.default' => 'signal']);
    app()->forgetInstance(Design::class);

    $heading = (string) Heading::make(app(Design::class))->text('Title')->level(1)->toHtml();

    expect($heading)
        ->toContain('font-semibold')
        ->not->toContain('font-bold');
});
