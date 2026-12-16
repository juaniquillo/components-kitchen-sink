<?php

declare(strict_types=1);

use App\DesignSystem\DesignFonts;
use Juaniquillo\BackendDesignSystem\Components\Badge;
use Juaniquillo\BackendDesignSystem\Components\Button;
use Juaniquillo\BackendDesignSystem\Components\Card;
use Juaniquillo\BackendDesignSystem\Components\Checkbox;
use Juaniquillo\BackendDesignSystem\Components\Dialog;
use Juaniquillo\BackendDesignSystem\Components\Heading;
use Juaniquillo\BackendDesignSystem\Components\Input;
use Juaniquillo\BackendDesignSystem\Components\Radio;
use Juaniquillo\BackendDesignSystem\Components\Select;
use Juaniquillo\BackendDesignSystem\Components\Textarea;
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

    expect(array_column($designs, 'label', ''))->toContain('Soft', 'Classic', 'Grove', 'Signal', 'Pop');

    foreach (['soft', 'classic', 'grove', 'signal', 'pop'] as $key) {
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

    foreach (['soft', 'classic', 'grove', 'signal', 'pop'] as $key) {
        $actual = array_map(fn (string $file): string => basename($file), applicationThemeFiles($key));

        sort($expected);
        sort($actual);

        expect($actual)->toBe($expected);
    }
});

it('lines card footers up within a shared row', function () {
    // The container is a full-height column and the footer absorbs the
    // slack, so cards sharing a grid row end on the same line.
    foreach (['soft', 'classic', 'grove', 'signal', 'pop'] as $key) {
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

    foreach (['soft', 'classic', 'grove', 'signal', 'pop'] as $key) {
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

    foreach (['success', 'info', 'warning', 'danger'] as $variant) {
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

it('keeps the signal default badge neutral through the muted scale', function () {
    // The default chip no longer paints itself: the component composes it
    // from the muted surface and the on-surface ink, and both stay zinc.
    $surface = (array) include applicationThemesPath('signal').'/surface.blade.php';
    $ink = (array) include applicationThemesPath('signal').'/ink.blade.php';
    $badge = (array) include applicationThemesPath('signal').'/badge.blade.php';

    expect($surface['muted'])
        ->toContain('bg-zinc-100')
        ->toContain('dark:bg-zinc-800')
        ->and($ink['on-surface'])
        ->toContain('text-zinc-800')
        ->toContain('dark:text-zinc-100')
        ->and($badge['default'])->not->toContain('border');
});

it('gives pop a blue accent and a light-mode sticker lift', function () {
    $radius = (array) include applicationThemesPath('pop').'/radius.blade.php';
    $shadow = (array) include applicationThemesPath('pop').'/shadow.blade.php';
    $surface = (array) include applicationThemesPath('pop').'/surface.blade.php';
    $button = (array) include applicationThemesPath('pop').'/button.blade.php';
    $card = (array) include applicationThemesPath('pop').'/card.blade.php';

    expect($radius)->toBe([
        'none' => 'rounded-none',
        'sm' => 'rounded-xl',
        'md' => 'rounded-3xl',
        'lg' => 'rounded-[2.5rem]',
        'full' => 'rounded-full',
    ]);

    // The offset is small on cards and dramatic on the top layer, and it is
    // a light-mode signature: after dark the steps are soft shadows, so no
    // coloured glow sits against the night page.
    expect($shadow['sm'])
        ->toContain('shadow-[2px_2px_0_0_')
        ->toContain('dark:shadow-sm')
        ->and($shadow['lg'])->toContain('shadow-[8px_8px_0_0_')->toContain('dark:shadow-lg')
        ->and($shadow['xl'])->toContain('shadow-[12px_12px_0_0_')->toContain('dark:shadow-xl');

    // The accent lives in the inverse surface now, and the light primary
    // darkens on hover so its white label keeps its contrast.
    expect($surface['inverse'])
        ->toContain('bg-blue-600')
        ->toContain('dark:bg-blue-300')
        ->and($surface['hover-inverse'])->toContain('hover:bg-blue-700')
        ->and($button['primary'])->toContain('border-2');

    // The heavy outline belongs to the controls; static surfaces stay quiet.
    expect($card['container'])
        ->toContain('border')
        ->not->toContain('border-2');

    expect(DesignFonts::for('pop')['display'])->toContain('Fredoka')
        ->and(DesignFonts::for('pop')['sans'])->toContain('Nunito Sans');
});

it('paints pop cards and buttons from its own scales', function () {
    config(['backend-design-system.default' => 'pop']);
    app()->forgetInstance(Design::class);

    $design = app(Design::class);

    $card = (string) Card::make($design)->title('Card')->body('Body')->toHtml();
    $button = (string) Button::make($design)->label('Save')->toHtml();

    expect($card)
        ->toContain('rounded-3xl')
        ->toContain('shadow-[2px_2px_0_0_')
        ->and($button)->toContain('rounded-3xl');
});

it('gives pop badges a thin tinted rule in both modes', function () {
    $badge = (array) include applicationThemesPath('pop').'/badge.blade.php';

    // The chip keeps an edge without going back to the heavy outline: one
    // pixel, in the same hue as the fill, with a dark pair of its own.
    foreach (['default', 'success', 'info', 'warning', 'danger'] as $variant) {
        expect($badge[$variant])
            ->toContain('border border-')
            ->toContain('dark:border-')
            ->not->toContain('border-2');
    }
});

it('gives headings a ladder with display H1s and quiet kickers', function () {
    // Display H1/H2 carry the page, H3/H4 title cards, H5/H6 label.
    foreach (['soft', 'classic', 'grove', 'signal', 'pop'] as $key) {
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

it('gives both designs a chart and a stat theme', function () {
    foreach (['soft', 'classic', 'grove', 'signal', 'pop'] as $key) {
        $stat = (array) include applicationThemesPath($key).'/stat.blade.php';

        expect($stat)->toHaveKeys(['value', 'label', 'delta', 'delta-up', 'delta-down', 'delta-flat'])
            ->and($stat['value'])->toContain('text-2xl');
    }
});

it('leaves weight and elevation to their shared scales', function () {
    // A component theme that hardcodes a font weight or a shadow would
    // quietly beat the scale through Tailwind's CSS order.
    foreach (['soft', 'classic', 'grove', 'signal', 'pop'] as $key) {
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

it('gives every application design the appearance token scales', function () {
    $keys = [
        'accent' => ['default'],
        'surface' => ['raised', 'sunken', 'sunken-soft', 'hover', 'inverse', 'muted', 'hover-raised', 'hover-inverse', 'hover-muted'],
        'ink' => ['strong', 'body', 'muted', 'faint', 'hover-strong', 'inverse', 'on-surface'],
        'line' => ['default', 'strong', 'hover', 'divider', 'accent', 'control'],
        'control' => ['sm', 'md', 'lg'],
        'focus' => ['default'],
    ];

    foreach (['soft', 'classic', 'grove', 'signal', 'pop'] as $key) {
        foreach ($keys as $file => $expected) {
            $tokens = (array) include applicationThemesPath($key).'/'.$file.'.blade.php';

            expect(array_keys($tokens))->toBe($expected, $key.' / '.$file);
        }
    }
});

it('leaves neutral chrome to the appearance scales', function () {
    foreach (['soft', 'classic', 'grove', 'signal', 'pop'] as $key) {
        // Passive containers: the component composes the surface and the
        // line, so a hardcoded background or ink would fight the token.
        foreach (['card', 'dialog', 'table', 'accordion'] as $file) {
            $theme = (array) include applicationThemesPath($key).'/'.$file.'.blade.php';

            expect($theme['container'])
                ->not->toContain('bg-', $key.' / '.$file)
                ->not->toContain('text-', $key.' / '.$file);
        }

        // Only the danger look still paints its own background.
        $button = (array) include applicationThemesPath($key).'/button.blade.php';

        foreach (['primary', 'secondary', 'ghost'] as $variant) {
            expect($button[$variant])->not->toContain('bg-', $key.' / button.'.$variant);
        }

        // Fields take their text colour from ink.on-surface; only the
        // placeholder keeps a colour of its own.
        foreach (['input', 'select', 'textarea'] as $file) {
            $theme = (array) include applicationThemesPath($key).'/'.$file.'.blade.php';

            expect($theme['default'])
                ->not->toMatch('/(?<!placeholder:)text-[a-z]+-\d{2,3}/', $key.' / '.$file);
        }

        // Checkbox and radio accents come from the accent scale, not box.
        foreach (['checkbox', 'radio'] as $file) {
            $theme = (array) include applicationThemesPath($key).'/'.$file.'.blade.php';

            expect($theme['box'])->toBe('', $key.' / '.$file);
        }
    }
});

it('gives checkbox and radio their accent from the accent scale', function () {
    $expectations = [
        'classic' => ['accent-slate-900', 'dark:accent-slate-100'],
        'soft' => ['accent-indigo-600', 'dark:accent-indigo-400'],
        'grove' => ['accent-emerald-800', 'dark:accent-emerald-400'],
        'signal' => ['accent-blue-600', 'dark:accent-blue-400'],
        'pop' => ['accent-blue-600', 'dark:accent-blue-400'],
    ];

    foreach ($expectations as $key => $tokens) {
        $accent = (array) include applicationThemesPath($key).'/accent.blade.php';

        expect($accent)->toBe(['default' => implode(' ', $tokens)]);

        config(['backend-design-system.default' => $key]);
        app()->forgetInstance(Design::class);

        $design = app(Design::class);

        $checkbox = (string) Checkbox::make($design)->name('terms')->label('Accept')->toHtml();
        $radio = (string) Radio::make($design)->name('plan')->value('free')->label('Free')->toHtml();

        foreach ($tokens as $token) {
            expect($checkbox)->toContain($token)
                ->and($radio)->toContain($token);
        }
    }
});

it('paints fields from the on-surface ink', function () {
    $expectations = [
        'classic' => ['text-slate-700', 'dark:text-slate-200'],
        'soft' => ['text-zinc-900', 'dark:text-zinc-100'],
        'grove' => ['text-stone-900', 'dark:text-stone-100'],
        'signal' => ['text-zinc-800', 'dark:text-zinc-100'],
        'pop' => ['text-zinc-950', 'dark:text-zinc-50'],
    ];

    foreach ($expectations as $key => $tokens) {
        $ink = (array) include applicationThemesPath($key).'/ink.blade.php';

        expect($ink['on-surface'])->toBe(implode(' ', $tokens));

        config(['backend-design-system.default' => $key]);
        app()->forgetInstance(Design::class);

        $design = app(Design::class);

        $fields = [
            (string) Input::make($design)->name('email')->toHtml(),
            (string) Select::make($design)->name('country')->options(['es' => 'Spain'])->toHtml(),
            (string) Textarea::make($design)->name('notes')->toHtml(),
        ];

        foreach ($fields as $html) {
            foreach ($tokens as $token) {
                expect($html)->toContain($token);
            }
        }
    }
});
