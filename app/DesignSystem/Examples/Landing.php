<?php

declare(strict_types=1);

namespace App\DesignSystem\Examples;

use App\DesignSystem\Brand;
use Illuminate\Support\ViewErrorBag;
use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\Factories\ComponentFactory;
use Juaniquillo\BackendComponents\Factories\LocalThemeComponentFactory;
use Juaniquillo\BackendComponents\MainBackendComponent;
use Juaniquillo\BackendDesignSystem\Components\Accordion;
use Juaniquillo\BackendDesignSystem\Components\Badge;
use Juaniquillo\BackendDesignSystem\Components\Button;
use Juaniquillo\BackendDesignSystem\Components\Card;
use Juaniquillo\BackendDesignSystem\Components\Checkbox;
use Juaniquillo\BackendDesignSystem\Components\Divider;
use Juaniquillo\BackendDesignSystem\Components\Field;
use Juaniquillo\BackendDesignSystem\Components\Form as FormComponent;
use Juaniquillo\BackendDesignSystem\Components\Heading;
use Juaniquillo\BackendDesignSystem\Components\Inline;
use Juaniquillo\BackendDesignSystem\Components\Input;
use Juaniquillo\BackendDesignSystem\Components\Link;
use Juaniquillo\BackendDesignSystem\Components\Stack;
use Juaniquillo\BackendDesignSystem\Components\Text;
use Juaniquillo\BackendDesignSystem\Designs\Design;
use Juaniquillo\BackendDesignSystem\Theme\BadgeVariant;
use Juaniquillo\BackendDesignSystem\Theme\ButtonVariant;
use Juaniquillo\BackendDesignSystem\Theme\Size;
use RuntimeException;

/**
 * The Acme Studio landing page, composed from package components only.
 *
 * A promotion page, not an app shell: no nav, no switchers, just a hero
 * with a product preview, proof, features, pricing with a billing toggle,
 * an FAQ accordion, a newsletter form and a footer with one outbound
 * link. Designs switch through /design-system/{design} like the dashboard.
 */
final class Landing
{
    /**
     * @return array<int, float|int>
     */
    private const REVENUE = [4.1, 4.4, 3.9, 4.8, 5.2, 5.0, 5.6, 5.9, 5.4, 6.1, 6.4, 6.9];

    /**
     * @return array<int, string>
     */
    private const MONTHS = ['J', 'F', 'M', 'A', 'M', 'J', 'J', 'A', 'S', 'O', 'N', 'D'];

    /**
     * The hero owns a full-bleed brand wash band; the inner column
     * stays centred like the rest of the page.
     */
    public static function hero(Design $design): MainBackendComponent
    {
        $inner = Stack::make($design)
            ->space(Size::Lg)
            ->attributes(['class' => 'text-center'])
            ->children([
                self::centered($design, Brand::lockup()),
                Inline::make($design)
                    ->space(Size::Sm)
                    ->attributes(['class' => 'justify-center'])
                    ->children([
                        Badge::make($design)->label('New')->variant(BadgeVariant::Info),
                        Link::make($design)->label('Acme Studio 2.0 is live')->href(Brand::WEBSITE)->external(),
                    ]),
                self::eyebrow('Invoicing, on autopilot'),
                Heading::make($design)->text('Invoices that pay themselves')->level(1),
                Text::make($design)->text('Acme Studio chases late payments, reconciles the books and shows you the month at a glance, so Thursday afternoons belong to you again.')->size(Size::Lg),
                Inline::make($design)
                    ->space(Size::Sm)
                    ->attributes(['class' => 'justify-center'])
                    ->children([
                        Brand::element(ComponentEnum::LINK)
                            ->setContent('See it live')
                            ->setAttributes(['href' => route('design-system.dashboard', ['design' => $design->key])])
                            ->setThemes(['brand' => 'cta']),
                        Brand::element(ComponentEnum::LINK)
                            ->setContent('Our website')
                            ->setAttributes([
                                'href' => Brand::WEBSITE,
                                'target' => '_blank',
                                'rel' => 'noopener noreferrer',
                            ])
                            ->setThemes(['brand' => 'cta-secondary']),
                    ]),
            ]);

        return Brand::element(ComponentEnum::DIV)
            ->setThemes(['brand' => 'wash'])
            ->setContent(
                self::element($design, ComponentEnum::DIV)
                    ->setAttribute('class', 'mx-auto max-w-3xl')
                    ->setContent($inner->component())
            );
    }

    /**
     * The product preview as two cards, like the dashboard: trend and
     * composition side by side, no legend. The donut's centre already
     * names the total, so the card needs no label list.
     */
    public static function preview(Design $design): MainBackendComponent
    {
        $trend = Card::make($design)
            ->title('Revenue by month')
            ->body(Chart::bars(
                $design,
                self::REVENUE,
                self::MONTHS,
                'Revenue by month, January to December',
                [],
                'h-56',
            ))
            ->footer(Inline::make($design)->space(Size::Sm)->children([
                Badge::make($design)->label('Live')->variant(BadgeVariant::Success),
                Text::make($design)->text('Updated just now'),
            ]));

        $mix = Card::make($design)
            ->title('Revenue by channel')
            ->body(Chart::donut($design, Chart::CHANNELS, 'Revenue share by channel'))
            ->footer(Badge::make($design)->label('Total €48.3k')->variant(BadgeVariant::Success));

        return self::element($design, ComponentEnum::DIV)
            ->setAttribute('class', 'grid gap-4 lg:grid-cols-3')
            ->setContents([
                self::element($design, ComponentEnum::DIV)
                    ->setAttribute('class', 'min-w-0 lg:col-span-2')
                    ->setContent($trend->component()),
                self::element($design, ComponentEnum::DIV)
                    ->setAttribute('class', 'min-w-0')
                    ->setContent($mix->component()),
            ]);
    }

    /**
     * The proof band: eyebrow, customer rows with glyphs, hairlines.
     * One array drives rows, marks and names so they cannot drift;
     * each client carries its own colour and voice from the type theme.
     */
    public static function proof(Design $design): Stack
    {
        $clients = [
            ['name' => 'Meridian', 'logo' => 'meridian'],
            ['name' => 'Foundry', 'logo' => 'foundry'],
            ['name' => 'NorthLoop', 'logo' => 'northloop'],
            ['name' => 'Copperline', 'logo' => 'copperline'],
        ];

        $rows = [];

        foreach ($clients as $client) {
            $mark = Brand::element(ComponentEnum::SPAN);

            $rows[] = Brand::element(ComponentEnum::SPAN)
                ->setThemes(['type' => ['client', 'client-'.$client['logo']]])
                ->setContents([
                    $mark
                        ->setAttributes(['aria-hidden' => 'true'])
                        ->setThemes(['type' => 'logo-'.$client['logo']]),
                    self::voice('wordmark', $client['name']),
                ]);
        }

        return Stack::make($design)
            ->space(Size::Md)
            ->attributes(['class' => 'text-center'])
            ->children([
                Divider::make($design),
                self::eyebrow('Trusted by finance teams at'),
                Inline::make($design)
                    ->space(Size::Lg)
                    ->attributes(['class' => 'flex-wrap justify-center'])
                    ->children($rows),
                Divider::make($design),
            ]);
    }

    /**
     * The features as a section: eyebrow, display heading, lead, cards.
     */
    public static function features(Design $design): MainBackendComponent
    {
        $features = [
            ['icon' => 'bolt', 'title' => 'Chases itself', 'body' => 'Reminders go out on your schedule, with the overdue total attached. Nothing to remember, nothing to dread.'],
            ['icon' => 'shield', 'title' => 'Reconciles itself', 'body' => 'Payments match their invoices the moment they land, and the books stay audit-ready without a spreadsheet.'],
            ['icon' => 'layers', 'title' => 'Reports itself', 'body' => 'The month, the quarter and the channel mix render as charts you can read in one glance, every glance.'],
        ];

        $cards = [];

        foreach ($features as $feature) {
            // The glyph lives inside the heading: one element, the
            // heading's ink, and a single text node in the outline.
            // The flex row keeps the 16px mask level with the type.
            $heading = Heading::make($design)->text($feature['title'])->level(3)
                ->attributes(['class' => 'flex items-center gap-2'])
                ->component();

            if (! $heading instanceof MainBackendComponent) {
                throw new RuntimeException('Landing builds MainBackendComponent instances.');
            }

            $cards[] = Card::make($design)
                ->title($heading->prependContent(self::glyph($design, $feature['icon'])))
                ->body(Text::make($design)->text($feature['body']));
        }

        $stack = Stack::make($design)
            ->space(Size::Lg)
            ->children([
                Stack::make($design)
                    ->space(Size::Sm)
                    ->attributes(['class' => 'text-center'])
                    ->children([
                        self::eyebrow('Why Acme'),
                        Heading::make($design)->text('Everything handled')->level(2),
                        Text::make($design)->text('Reminders, reconciliation and reporting — three jobs you never think about again.')->size(Size::Lg),
                    ]),
                self::element($design, ComponentEnum::DIV)
                    ->setAttribute('class', 'grid gap-4 sm:grid-cols-2 lg:grid-cols-3')
                    ->setContents(array_map(
                        static function (Card $card): MainBackendComponent {
                            $component = $card->component();

                            if (! $component instanceof MainBackendComponent) {
                                throw new RuntimeException('Landing builds MainBackendComponent instances.');
                            }

                            return $component;
                        },
                        $cards,
                    )),
            ])
            ->component();

        if (! $stack instanceof MainBackendComponent) {
            throw new RuntimeException('Landing builds MainBackendComponent instances.');
        }

        return $stack;
    }

    public static function pricing(Design $design): Card
    {
        $plans = [
            self::plan($design, 'Starter', '$0', 'For trying the waters', ['3 active clients', 'Monthly reports']),
            self::plan($design, 'Team', null, 'For studios that bill weekly', ['Unlimited clients', 'Automatic reminders', 'Channel breakdown'], true),
            self::plan($design, 'Enterprise', 'Custom', 'For finance departments', ['Everything in Team', 'Audit log', 'Dedicated support']),
        ];

        // The toggle swaps complete button themes like the dashboard tabs
        // swap tab themes, so exactly one painted state applies at a time.
        $primary = (string) $design->themeManager->processTheme('button', ButtonVariant::Primary->value);
        $ghost = (string) $design->themeManager->processTheme('button', ButtonVariant::Ghost->value);

        return Card::make($design)
            ->title('Pricing that bills itself')
            ->body(Stack::make($design)
                ->space(Size::Md)
                ->attributes(['x-data' => '{ yearly: false }'])
                ->children([
                    Brand::element(ComponentEnum::DIV)
                        ->setThemes(['type' => 'segmented'])
                        ->setAttributes(['role' => 'group', 'aria-label' => 'Billing period'])
                        ->setContents([
                            self::toggle($design, 'Monthly', 'yearly = false', '! yearly', $primary, $ghost),
                            self::toggle($design, 'Yearly', 'yearly = true', 'yearly', $primary, $ghost),
                        ]),                    self::element($design, ComponentEnum::DIV)
                        ->setAttribute('class', 'grid gap-4 md:grid-cols-3')
                        ->setContents(array_map(
                            static function (Card $plan): MainBackendComponent {
                                $component = $plan->component();

                                if (! $component instanceof MainBackendComponent) {
                                    throw new RuntimeException('Landing builds MainBackendComponent instances.');
                                }

                                return $component;
                            },
                            $plans,
                        )),
                ]));
    }

    /**
     * One half of the billing toggle: the base shape comes from the type
     * theme, the pressed paint from the design's button theme.
     */
    private static function toggle(Design $design, string $label, string $click, string $active, string $primary, string $ghost): MainBackendComponent
    {
        return Brand::element(ComponentEnum::BUTTON)
            ->setContent($label)
            ->setThemes(['type' => 'segment'])
            ->setAttributes([
                'type' => 'button',
                'x-on:click' => $click,
                'x-bind:aria-pressed' => $active,
                'x-bind:class' => sprintf("{ '%s': %s, '%s': ! (%s) }", $primary, $active, $ghost, $active),
            ]);
    }

    public static function faq(Design $design): Stack
    {
        $questions = [
            ['Is there a free trial?', 'Yes. Starter is free forever for three active clients, and every paid plan starts with a fourteen-day trial. No card required.', true],
            ['Can I cancel any time?', 'Yes. Cancel from settings and the plan runs to the end of the billing period. Your data stays exportable for a year.'],
            ['How do I bring my old invoices?', 'Upload a CSV or connect your bank and Acme matches historic payments to invoices as they import. Most studios finish in an afternoon.'],
            ['Is my data safe?', 'Data is encrypted in transit and at rest, backed up daily, and never sold. Enterprise adds an audit log and SSO.'],
            ['Do you offer support?', 'Every plan includes email support from people, not scripts. Team and Enterprise add priority queues and onboarding calls.'],
        ];

        $items = [];

        foreach ($questions as $item) {
            [$question, $answer] = $item;
            $open = $item[2] ?? false;

            $items[] = Accordion::make($design)
                ->summary($question)
                ->content(Text::make($design)->text($answer))
                ->open($open);
        }

        return Stack::make($design)
            ->space(Size::Md)
            ->children([
                self::eyebrow('Questions'),
                Heading::make($design)->text('Frequently asked questions')->level(2),
                ...$items,
            ]);
    }

    /**
     * The closing invitation: eyebrow, display heading, lead and the
     * form itself. No card: the page is flat sections, and this one
     * ends it. The #newsletter anchor and the flash live in the view.
     */
    public static function newsletter(Design $design): Stack
    {
        $bag = session('errors');
        $error = $bag instanceof ViewErrorBag ? $bag->first('newsletter-email') : null;

        $old = old('newsletter-email');

        return Stack::make($design)
            ->space(Size::Md)
            ->attributes(['class' => 'text-center'])
            ->children([
                self::eyebrow('Stay in the loop'),
                Heading::make($design)->text('Get product updates')->level(2),
                Text::make($design)->text('One short email when something ships. No noise, unsubscribe anytime.')->size(Size::Lg),
                FormComponent::make($design)
                    ->action(route('design-system.landing.subscribe', ['design' => $design->key]))
                    ->method('post')
                    ->csrf()
                    ->attributes(['class' => 'mx-auto w-full max-w-md text-left'])
                    ->fields([
                        Field::make($design)->label('Email')->input(
                            Input::make($design)->name('newsletter-email')->type('email')
                                ->value(is_string($old) ? $old : null)
                                ->required()
                        )->required()->error(is_string($error) ? $error : null),
                        Checkbox::make($design)->name('updates')->label('Email me product updates'),
                    ])
                    ->actions(Brand::element(ComponentEnum::BUTTON)
                        ->setContent('Notify me')
                        ->setAttributes(['type' => 'submit'])
                        ->setThemes(['brand' => 'cta'])),
            ]);
    }

    public static function footer(Design $design): Stack
    {
        return Stack::make($design)
            ->space(Size::Sm)
            ->attributes(['class' => 'text-center'])
            ->children([
                Divider::make($design),
                self::centered($design, Brand::element(ComponentEnum::DIV)
                    ->setThemes(['brand' => 'accent'])
                    ->setContent(Brand::lockup())),
                Text::make($design)->text('© 2026 Acme Studio. All rights reserved.'),
                Link::make($design)->label('Our website')->href(Brand::WEBSITE)->external(),
            ]);
    }

    /**
     * One pricing plan: names are eyebrows, prices are display figures,
     * neither enters the document outline. Every card carries a billing
     * caption that flips with the toggle, and the Team card compares
     * its monthly figure against the yearly one.
     */
    private static function plan(Design $design, string $name, ?string $price, string $blurb, array $points, bool $popular = false): Card
    {
        $amount = self::price($price ?? '$24/mo', $price === null ? ['x-text' => "yearly ? '$20/mo' : '$24/mo'"] : []);

        // Only the Team plan has a numeric yearly figure, so only it
        // names the yearly total: $240 is twelve months at $20.
        $yearlyCaption = $price === null ? 'Billed yearly · $240/yr' : 'Billed yearly';

        $priceRow = $amount;

        if ($popular) {
            $priceRow = Inline::make($design)->space(Size::Sm)->children([
                self::voice('struck', '$24/mo', ['x-show' => 'yearly', 'x-cloak' => '']),
                $amount,
            ]);
        }

        $blurbRow = Text::make($design)->text($blurb);

        if ($popular) {
            $blurbRow = Inline::make($design)->space(Size::Sm)->children([
                $blurbRow,
                Badge::make($design)->label('2 months free')->variant(BadgeVariant::Success)
                    ->attributes(['x-show' => 'yearly', 'x-cloak' => '']),
            ]);
        }

        $card = Card::make($design)
            ->title(Stack::make($design)
                ->space(Size::Sm)
                ->children([
                    $popular
                        ? Inline::make($design)->space(Size::Sm)->children([
                            self::eyebrow($name),
                            Badge::make($design)->label('Popular')->variant(BadgeVariant::Success),
                        ])
                        : self::eyebrow($name),
                    $priceRow,
                    self::voice('note', 'Billed monthly', [
                        'aria-live' => 'polite',
                        'x-text' => "yearly ? '{$yearlyCaption}' : 'Billed monthly'",
                    ]),
                    $blurbRow,
                ]))
            ->body(Stack::make($design)
                ->space(Size::Sm)
                ->children(array_map(
                    fn (string $point): Text => Text::make($design)->text('· '.$point),
                    $points,
                )))
            ->footer($popular
                ? Brand::element(ComponentEnum::LINK)
                    ->setContent($name === 'Enterprise' ? 'Talk to us' : 'Start free')
                    ->setAttributes([
                        'href' => Brand::WEBSITE,
                        'target' => '_blank',
                        'rel' => 'noopener noreferrer',
                    ])
                    ->setThemes(['brand' => 'cta'])
                : Button::make($design)
                    ->label($name === 'Enterprise' ? 'Talk to us' : 'Start free')
                    ->variant(ButtonVariant::Ghost)
                    ->attributes(['onclick' => "window.open('".Brand::WEBSITE."', '_blank', 'noopener')"]));

        return $card;
    }

    /**
     * A themed paragraph from the shared type voice.
     *
     * @param  array<string, int|string>  $attributes
     */
    private static function voice(string $variant, string $text, array $attributes = []): MainBackendComponent
    {
        $line = Brand::element(ComponentEnum::PARAGRAPH)
            ->setContent($text)
            ->setThemes(['type' => $variant]);

        return $attributes === [] ? $line : $line->setAttributes($attributes);
    }

    /**
     * A section label in small caps, muted so the heading carries
     * the weight. Never a heading: eyebrows stay out of the outline.
     */
    private static function eyebrow(string $text): MainBackendComponent
    {
        return self::voice('eyebrow', $text);
    }

    /**
     * A plan price: display size without entering the document outline.
     *
     * @param  array<string, int|string>  $attributes
     */
    private static function price(string $text, array $attributes = []): MainBackendComponent
    {
        return self::voice('price', $text, $attributes);
    }

    /**
     * The brand mark centred for the hero and the footer stacks.
     */
    private static function centered(Design $design, MainBackendComponent $content): MainBackendComponent
    {
        return self::element($design, ComponentEnum::DIV)
            ->setAttribute('class', 'flex justify-center')
            ->setContent($content);
    }

    /**
     * A feature glyph: an icon mask tinted with the brand pair, so it
     * reads green on light cards and stays luminous on dark ones.
     */
    private static function glyph(Design $design, string $icon): MainBackendComponent
    {
        $glyph = LocalThemeComponentFactory::make(ComponentEnum::SPAN);

        if (! $glyph instanceof MainBackendComponent) {
            throw new RuntimeException('Landing builds MainBackendComponent instances.');
        }

        return $glyph
            ->setAttributes(['aria-hidden' => 'true'])
            ->setThemes(['nav' => 'icon-'.$icon, 'brand' => 'icon']);
    }

    /**
     * Plain elements rendered through the design's theme manager.
     */
    private static function element(Design $design, ComponentEnum $name): MainBackendComponent
    {
        $component = ComponentFactory::make($name);

        if (! $component instanceof MainBackendComponent) {
            throw new RuntimeException('Landing builds MainBackendComponent instances.');
        }

        return $component->setThemeManager($design->themeManager);
    }
}
