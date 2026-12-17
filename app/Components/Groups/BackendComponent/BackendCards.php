<?php

declare(strict_types=1);

namespace App\Components\Groups\BackendComponent;

use App\Components\Contracts\Component;
use App\Components\Options\ContainerOptions;
use App\Components\Options\Enums\Items;
use App\Components\Options\Enums\Justify;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\Factories\ComponentFactory;
use Juaniquillo\BackendComponents\Factories\LocalThemeComponentFactory;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

class BackendCards implements Component
{
    use IsGroup;

    public const NAME = 'Backend Cards';

    public function options(): GroupOptions
    {
        return new GroupOptions(
            container: new ContainerOptions(
                flexColumn: true,
                justify: Justify::Start,
                items: Items::Stretch,
            ),
        );
    }

    /** @return array<array-key, mixed> */
    public function items(): array
    {
        return [
            self::simple(),
            self::titled(),
            self::actions(),
            self::elevated(),
            self::compact(),
        ];
    }

    public static function simple(): BackendComponent
    {
        return self::card(
            header: [self::title('Card title')],
            body: [self::body('A simple card body composed from backend components.')],
            footer: [self::footerText('Updated just now')],
        );
    }

    public static function titled(): BackendComponent
    {
        return self::card(
            header: [self::title('Card with subtitle', 'h3', 'Supporting context below the title')],
            body: [self::body('Cards support H2 and H3 titles with an optional subtitle.')],
            footer: [self::footerText('Last updated 5 minutes ago')],
        );
    }

    public static function actions(): BackendComponent
    {
        return self::card(
            header: [self::title('Invite teammate')],
            body: [self::body('Send an invitation to join this workspace.')],
            footer: [
                self::button('Cancel', 'secondary'),
                self::button('Send invite', 'default'),
            ],
        );
    }

    public static function elevated(): BackendComponent
    {
        return self::card(
            header: [self::title('Elevated card')],
            body: [self::body('A card with a deeper shadow for higher emphasis.')],
            footer: [self::footerText('Elevated variant')],
            elevated: true,
        );
    }

    public static function compact(): BackendComponent
    {
        return self::card(
            header: [self::title('Compact card', 'h3')],
            body: [self::body('A tighter padding variant for dense layouts.')],
            footer: [self::footerText('Compact variant')],
            compact: true,
        );
    }

    /**
     * @param  array<int, BackendComponent>  $header
     * @param  array<int, BackendComponent>  $body
     * @param  array<int, BackendComponent>|null  $footer
     */
    private static function card(array $header, array $body, ?array $footer = null, bool $elevated = false, bool $compact = false): BackendComponent
    {
        $container = LocalThemeComponentFactory::make(ComponentEnum::DIV)
            ->setTheme('card', $elevated ? ['container', 'elevated'] : 'container');

        $contents = [
            LocalThemeComponentFactory::make(ComponentEnum::DIV)
                ->setTheme('card', $compact ? 'header-compact' : 'header')
                ->setContents($header),
            LocalThemeComponentFactory::make(ComponentEnum::DIV)
                ->setTheme('card', $compact ? 'body-compact' : 'body')
                ->setContents($body),
        ];

        if ($footer !== null) {
            $contents[] = LocalThemeComponentFactory::make(ComponentEnum::DIV)
                ->setTheme('card', $compact ? 'footer-compact' : 'footer')
                ->setContents($footer);
        }

        return $container->setContents($contents);
    }

    private static function title(string $text, string $level = 'h2', ?string $subtitle = null): BackendComponent
    {
        $heading = ComponentFactory::make($level === 'h3' ? ComponentEnum::H3 : ComponentEnum::H2)
            ->setContent($text)
            ->setThemes([
                'font' => 'semibold',
                'text' => $level === 'h3' ? 'lg' : 'xl',
                'color' => ['default', 'default-dark'],
            ]);

        if ($subtitle === null) {
            return $heading;
        }

        return ComponentFactory::make(ComponentEnum::DIV)
            ->setThemes([
                'display' => 'flex',
                'flex' => ['col', 'gap-sm'],
            ])
            ->setContents([
                $heading,
                ComponentFactory::make(ComponentEnum::SPAN)
                    ->setContent($subtitle)
                    ->setThemes([
                        'text' => 'sm',
                        'color' => ['secondary', 'secondary-dark'],
                    ]),
            ]);
    }

    private static function body(string $text): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::PARAGRAPH)
            ->setContent($text)
            ->setThemes([
                'text' => 'md',
                'color' => ['default', 'default-dark'],
            ]);
    }

    private static function footerText(string $text): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::SPAN)
            ->setContent($text)
            ->setThemes([
                'text' => 'sm',
                'color' => ['secondary', 'secondary-dark'],
            ]);
    }

    private static function button(string $label, string $action, string $type = 'button'): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::BUTTON)
            ->setContent($label)
            ->setAttribute('type', $type)
            ->setThemes([
                'action' => $action,
                'padding' => 'button-compact',
                'color' => 'light',
            ]);
    }
}
