<?php

declare(strict_types=1);

namespace App\Home;

use App\Components\RouteCollectionGroup;
use App\DesignSystem\SiteMark;
use App\Menu\MainMenu;
use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\Factories\LocalThemeComponentFactory;
use Juaniquillo\BackendComponents\MainBackendComponent;
use Juaniquillo\BackendDesignSystem\Components\Alert;
use Juaniquillo\BackendDesignSystem\Components\Badge;
use Juaniquillo\BackendDesignSystem\Components\Button;
use Juaniquillo\BackendDesignSystem\Components\Card;
use Juaniquillo\BackendDesignSystem\Components\Checkbox;
use Juaniquillo\BackendDesignSystem\Components\Field;
use Juaniquillo\BackendDesignSystem\Components\Heading;
use Juaniquillo\BackendDesignSystem\Components\Inline;
use Juaniquillo\BackendDesignSystem\Components\Link;
use Juaniquillo\BackendDesignSystem\Components\Stack;
use Juaniquillo\BackendDesignSystem\Components\Text;
use Juaniquillo\BackendDesignSystem\Designs\Design;
use Juaniquillo\BackendDesignSystem\Theme\AlertVariant;
use Juaniquillo\BackendDesignSystem\Theme\BadgeVariant;
use Juaniquillo\BackendDesignSystem\Theme\ButtonVariant;
use Juaniquillo\BackendDesignSystem\Theme\Size;
use RuntimeException;

/**
 * The home page: an introduction, a live taste of the package, the
 * numbers, and a card per section. Copy speaks generically while the
 * lockup carries the Acme mark, since the examples own the Acme story.
 */
final class Home
{
    public static function hero(Design $design): MainBackendComponent
    {
        $component = Stack::make($design)
            ->space(Size::Lg)
            ->attributes(['class' => 'text-center'])
            ->children([
                self::centered(SiteMark::element(ComponentEnum::SPAN)
                    ->setThemes(['site' => 'accent'])
                    ->setContent(SiteMark::lockup('Components Kitchen Sink'))),
                self::voice('eyebrow', 'One sink, every package'),
                Heading::make($design)->text('Every package, rendered live')->level(1),
                Text::make($design)->text('Components, CRUDs, emails, the design system and the builder — the whole backend component family, running here in every design.')->size(Size::Lg),
                Inline::make($design)
                    ->space(Size::Sm)
                    ->attributes(['class' => 'justify-center'])
                    ->children([
                        SiteMark::element(ComponentEnum::LINK)
                            ->setContent('Explore the sections')
                            ->setAttributes(['href' => '#explore'])
                            ->setThemes(['site' => 'cta']),
                    ]),
            ])
            ->component();

        if (! $component instanceof MainBackendComponent) {
            throw new RuntimeException('Home builds MainBackendComponent instances.');
        }

        return $component;
    }

    /**
     * Three cards proving the package on this very page: actions,
     * status and a form, in the default design.
     */
    public static function taste(Design $design): MainBackendComponent
    {
        $cards = [
            Card::make($design)
                ->title('Actions')
                ->body(Inline::make($design)->space(Size::Sm)->children([
                    Button::make($design)->label('Save')->variant(ButtonVariant::Primary),
                    Button::make($design)->label('Cancel')->variant(ButtonVariant::Ghost),
                    Button::make($design)->label('Saving…')->variant(ButtonVariant::Primary)->disabled(),
                ])),
            Card::make($design)
                ->title('Status')
                ->body(Stack::make($design)->space(Size::Sm)->children([
                    Inline::make($design)->space(Size::Sm)->children([
                        Badge::make($design)->label('Live')->variant(BadgeVariant::Success),
                        Badge::make($design)->label('Pending')->variant(BadgeVariant::Warning),
                        Badge::make($design)->label('Failed')->variant(BadgeVariant::Danger),
                    ]),
                    Alert::make($design)
                        ->variant(AlertVariant::Info)
                        ->title('All systems nominal')
                        ->body('Every group below renders right here, right now.'),
                ])),
            Card::make($design)
                ->title('Form')
                ->body(Stack::make($design)->space(Size::Sm)->children([
                    Field::make($design)->label('Email')->input('taste-email')->required(),
                    Checkbox::make($design)->name('taste-updates')->label('Email me product updates'),
                    Button::make($design)->label('Subscribe')->variant(ButtonVariant::Primary)->type('button'),
                ])),
        ];

        $component = Stack::make($design)
            ->space(Size::Lg)
            ->children([
                Stack::make($design)
                    ->space(Size::Sm)
                    ->attributes(['class' => 'text-center'])
                    ->children([
                        self::voice('eyebrow', 'A taste'),
                        Heading::make($design)->text('The packages, live on this page')->level(2),
                        Text::make($design)->text('No screenshots: flip the theme toggle and watch every one of these answer.')->size(Size::Lg),
                    ]),
                self::grid(array_map(
                    static function (Card $card): MainBackendComponent {
                        $cardComponent = $card->component();

                        if (! $cardComponent instanceof MainBackendComponent) {
                            throw new RuntimeException('Home builds MainBackendComponent instances.');
                        }

                        return $cardComponent;
                    },
                    $cards,
                )),
            ])
            ->component();

        if (! $component instanceof MainBackendComponent) {
            throw new RuntimeException('Home builds MainBackendComponent instances.');
        }

        return $component;
    }

    /**
     * The numbers, derived so they cannot drift: packages from the
     * route collection, sections from the nav, designs from config.
     */
    public static function counts(Design $design): MainBackendComponent
    {
        $stats = [
            [(string) count(RouteCollectionGroup::list()), 'packages'],
            [(string) (count(MainMenu::items()) - 1), 'sections'],
            [(string) count(config('backend-design-system.designs', [])), 'designs'],
        ];

        $columns = [];

        foreach ($stats as [$figure, $label]) {
            $columns[] = Stack::make($design)
                ->space(Size::Sm)
                ->attributes(['class' => 'text-center'])
                ->children([
                    self::voice('figure', $figure),
                    self::voice('note', $label),
                ]);
        }

        $row = [];

        foreach ($columns as $index => $column) {
            if ($index > 0) {
                $row[] = SiteMark::element(ComponentEnum::DIV)
                    ->setAttributes([
                        'aria-hidden' => 'true',
                        'class' => 'hidden w-px self-stretch bg-current opacity-15 sm:block',
                    ]);
            }

            $row[] = $column;
        }

        $component = Stack::make($design)
            ->space(Size::Md)
            ->attributes(['class' => 'text-center'])
            ->children([
                self::voice('eyebrow', 'By the numbers'),
                Inline::make($design)
                    ->space(Size::Lg)
                    ->attributes(['class' => 'justify-center'])
                    ->children($row),
            ])
            ->component();

        if (! $component instanceof MainBackendComponent) {
            throw new RuntimeException('Home builds MainBackendComponent instances.');
        }

        return $component;
    }

    /**
     * One card per section of the site, driven by the nav items so the
     * two cannot drift apart.
     *
     * @return array<int, Card>
     */
    public static function explore(Design $design): array
    {
        $blurbs = [
            'Components' => 'Buttons, tables, dialogs and more, in every supported UI kit.',
            'Cruds' => 'Scaffolded admin screens with validation that just works.',
            'Emails' => 'Transactional mail rendered from MJML, previewed in the browser.',
            'Design System' => 'The component gallery and the theme switcher, in five designs.',
            'Builder' => 'Compose components visually and export the themes.',
        ];

        $cards = [];

        foreach (MainMenu::items() as $item) {
            if ($item['name'] === 'Home' || ! isset($blurbs[$item['name']])) {
                continue;
            }

            $cards[] = Card::make($design)
                ->title($item['name'])
                ->body(Text::make($design)->text($blurbs[$item['name']]))
                ->footer(Link::make($design)->label('Open →')->href($item['route']));
        }

        return $cards;
    }

    public static function footer(Design $design): MainBackendComponent
    {
        $component = Stack::make($design)
            ->space(Size::Sm)
            ->attributes(['class' => 'text-center'])
            ->children([
                Text::make($design)->text('Built with the backend component packages. The toggle up top switches the whole page.'),
            ])
            ->component();

        if (! $component instanceof MainBackendComponent) {
            throw new RuntimeException('Home builds MainBackendComponent instances.');
        }

        return $component;
    }

    /**
     * A themed paragraph from the shared type voice.
     *
     * @param  array<string, int|string>  $attributes
     */
    private static function voice(string $variant, string $text, array $attributes = []): MainBackendComponent
    {
        $line = SiteMark::element(ComponentEnum::PARAGRAPH)
            ->setContent($text)
            ->setThemes(['type' => $variant]);

        return $attributes === [] ? $line : $line->setAttributes($attributes);
    }

    private static function centered(MainBackendComponent $content): MainBackendComponent
    {
        $row = LocalThemeComponentFactory::make(ComponentEnum::DIV);

        if (! $row instanceof MainBackendComponent) {
            throw new RuntimeException('Home builds MainBackendComponent instances.');
        }

        return $row
            ->setAttribute('class', 'flex justify-center')
            ->setContent($content);
    }

    /**
     * @param  array<int, MainBackendComponent>  $cards
     */
    private static function grid(array $cards): MainBackendComponent
    {
        $grid = LocalThemeComponentFactory::make(ComponentEnum::DIV);

        if (! $grid instanceof MainBackendComponent) {
            throw new RuntimeException('Home builds MainBackendComponent instances.');
        }

        return $grid
            ->setAttribute('class', 'grid gap-4 sm:grid-cols-2 lg:grid-cols-3')
            ->setContents($cards);
    }
}
