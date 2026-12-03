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
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

class BackendDetails implements Component
{
    use IsGroup;

    const NAME = 'Backend Details';

    public function items(): array
    {
        return [
            'Closed details' => self::closed(),
            'Open details' => self::open(),
            'Named details' => self::named(),
            'Themed summary' => self::themed(),
        ];
    }

    public function options(): GroupOptions
    {
        return new GroupOptions(
            container: new ContainerOptions(
                flexColumn: true,
                flexGap: 'flex-gap',
                justify: Justify::Start,
                items: Items::Stretch,
            ),
        );
    }

    public static function closed(): BackendComponent
    {
        return self::details('What is this page?');
    }

    public static function open(): BackendComponent
    {
        return self::details('What is this page?')
            ->setAttribute('open', 'open');
    }

    public static function themed(): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::DETAILS)
            ->setContents([
                ComponentFactory::make(ComponentEnum::SUMMARY)
                    ->setContent('What is this page?')
                    ->setTheme('padding', [
                        'x-sm',
                        'y-xs',
                    ])
                    ->setTheme('background', 'default')
                    ->setTheme('border-radius', 'sm')
                    ->setTheme('color', 'light'),
                ComponentFactory::make(ComponentEnum::PARAGRAPH)
                    ->setTheme('padding', 'xs')
                    ->setContent('A kitchen sink of components built with backend-component trees.'),
            ]);
    }

    public static function named(?string $content = null): BackendComponent
    {
        $fallback = 'A kitchen sink of components built with backend-component trees.';

        return ComponentFactory::make(ComponentEnum::DIV)
            ->setTheme('background', 'secondary')
            ->setTheme('color', 'light')
            ->setTheme('border-radius', 'sm')
            ->setTheme('padding', [
                'x-sm',
                'y-xs',
            ])
            ->setContents([
                ComponentFactory::make(ComponentEnum::DETAILS)
                    ->setAttribute('name', 'details')
                    ->setTheme('border', 'bottom-sm')
                    ->setTheme('padding', 'xs')
                    ->setContents([
                        ComponentFactory::make(ComponentEnum::SUMMARY)
                            ->setTheme('cursor', 'pointer')
                            ->setContent('What is this page?'),
                        ComponentFactory::make(ComponentEnum::PARAGRAPH)
                            ->setTheme('padding', 'xs')
                            ->setContent($content ?? $fallback),
                    ]),
                ComponentFactory::make(ComponentEnum::DETAILS)
                    ->setAttribute('name', 'details')
                    ->setTheme('border', 'bottom-sm')
                    ->setTheme('padding', 'xs')
                    ->setContents([
                        ComponentFactory::make(ComponentEnum::SUMMARY)
                            ->setTheme('cursor', 'pointer')
                            ->setContent('What is this page 2?'),
                        ComponentFactory::make(ComponentEnum::PARAGRAPH)
                            ->setTheme('padding', 'xs')
                            ->setContent($content ?? $fallback),
                    ]),
                ComponentFactory::make(ComponentEnum::DETAILS)
                    ->setAttribute('name', 'details')
                    // ->setTheme('border', 'bottom-sm')
                    ->setTheme('padding', 'xs')
                    ->setContents([
                        ComponentFactory::make(ComponentEnum::SUMMARY)
                            ->setTheme('cursor', 'pointer')
                            ->setContent('What is this page 3?'),
                        ComponentFactory::make(ComponentEnum::PARAGRAPH)
                            ->setTheme('padding', 'xs')
                            ->setContent($content ?? $fallback),
                    ]),
            ]);
    }

    private static function details(string $summary, ?string $content = null): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::DETAILS)
            ->setContents([
                ComponentFactory::make(ComponentEnum::SUMMARY)
                    ->setContent($summary),
                ComponentFactory::make(ComponentEnum::PARAGRAPH)
                    ->setContent($content ?? 'A kitchen sink of components built with backend-component trees.'),
            ]);
    }
}
