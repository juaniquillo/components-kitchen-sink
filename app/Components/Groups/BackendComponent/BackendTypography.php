<?php

declare(strict_types=1);

namespace App\Components\Groups\BackendComponent;

use App\Components\Contracts\Component;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\Factories\ComponentFactory;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

class BackendTypography implements Component
{
    use IsGroup;

    public const NAME = 'Backend Typography';

    public function options(): GroupOptions
    {
        return new GroupOptions;
    }

    /** @return array<array-key, mixed> */
    public function items(): array
    {
        return [
            self::headings(),
            self::text(),
            self::inline(),
            self::variations(),
            self::links(),
        ];
    }

    public static function headings(): BackendComponent
    {
        $headings = [
            [ComponentEnum::H1, 'Heading 1', '4xl', 'bold'],
            [ComponentEnum::H2, 'Heading 2', '3xl', 'bold'],
            [ComponentEnum::H3, 'Heading 3', '2xl', 'semibold'],
            [ComponentEnum::H4, 'Heading 4', 'xl', 'semibold'],
            [ComponentEnum::H5, 'Heading 5', 'lg', 'medium'],
            [ComponentEnum::H6, 'Heading 6', 'sm', 'medium'],
        ];

        $contents = [];

        foreach ($headings as [$enum, $label, $size, $weight]) {
            $contents[] = ComponentFactory::make($enum)
                ->setContent($label)
                ->setThemes([
                    'text' => $size,
                    'font' => $weight,
                    'color' => ['default', 'default-dark'],
                ]);
        }

        return self::column($contents);
    }

    public static function text(): BackendComponent
    {
        $sizes = [
            ['Small text', 'sm'],
            ['Base text', 'md'],
            ['Large text', 'lg'],
            ['Extra large text', 'xl'],
        ];

        $contents = [];

        foreach ($sizes as [$label, $size]) {
            $contents[] = ComponentFactory::make(ComponentEnum::PARAGRAPH)
                ->setContent($label)
                ->setThemes([
                    'text' => $size,
                    'color' => ['default', 'default-dark'],
                ]);
        }

        return self::column($contents);
    }

    public static function inline(): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::PARAGRAPH)
            ->setThemes([
                'text' => 'md',
                'color' => ['default', 'default-dark'],
            ])
            ->setContents([
                'Normal text, ',
                ComponentFactory::make(ComponentEnum::BOLD)->setContent('bold text'),
                ', ',
                ComponentFactory::make(ComponentEnum::ITALIC)->setContent('italic text'),
                ', ',
                ComponentFactory::make(ComponentEnum::EM)->setContent('emphasized text'),
                ', ',
                ComponentFactory::make(ComponentEnum::STRONG)->setContent('strong text'),
                ', ',
                ComponentFactory::make(ComponentEnum::SMALL)->setContent('small text'),
                '.',
            ]);
    }

    public static function variations(): BackendComponent
    {
        return self::column([
            ComponentFactory::make(ComponentEnum::PARAGRAPH)
                ->setContent('Left aligned')
                ->setThemes([
                    'text' => ['left', 'sm'],
                    'color' => ['default', 'default-dark'],
                ]),
            ComponentFactory::make(ComponentEnum::PARAGRAPH)
                ->setContent('Center aligned')
                ->setThemes([
                    'text' => ['center', 'sm'],
                    'color' => ['default', 'default-dark'],
                ]),
            ComponentFactory::make(ComponentEnum::PARAGRAPH)
                ->setContent('Right aligned')
                ->setThemes([
                    'text' => ['right', 'sm'],
                    'color' => ['default', 'default-dark'],
                ]),
            ComponentFactory::make(ComponentEnum::PARAGRAPH)
                ->setContent('UpperCase and underline')
                ->setThemes([
                    'text' => ['uppercase', 'underline', 'sm'],
                    'color' => ['default', 'default-dark'],
                ]),
        ]);
    }

    public static function links(): BackendComponent
    {
        $links = [];

        foreach ([
            ['Internal link', '#', ['info', 'info-dark'], null],
            ['Secondary link', '#', ['secondary', 'secondary-dark'], null],
            ['External link', 'https://example.com', ['default', 'default-dark'], '_blank'],
        ] as [$label, $href, $color, $target]) {
            $link = ComponentFactory::make(ComponentEnum::LINK)
                ->setContent($label)
                ->setAttribute('href', $href)
                ->setThemes([
                    'color' => $color,
                    'text' => 'underline',
                ]);

            if ($target !== null) {
                $link->setAttribute('target', $target)
                    ->setAttribute('rel', 'noopener noreferrer');
            }

            $links[] = $link;
        }

        return ComponentFactory::make(ComponentEnum::COLLECTION)
            ->setContents($links);
    }

    /**
     * @param  array<int, BackendComponent>  $contents
     */
    private static function column(array $contents): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::DIV)
            ->setThemes([
                'display' => 'flex',
                'flex' => ['col', 'gap-sm'],
            ])
            ->setContents($contents);
    }
}
