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

class BackendLists implements Component
{
    use IsGroup;

    public const NAME = 'Backend Lists';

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
            self::unordered(),
            self::ordered(),
            self::nested(),
            self::unstyled(),
            self::divided(),
        ];
    }

    public static function unordered(): BackendComponent
    {
        return self::list(ComponentEnum::UL, ['unordered', 'inside'], [
            self::item('First item'),
            self::item('Second item'),
            self::item('Third item'),
        ]);
    }

    public static function ordered(): BackendComponent
    {
        return self::list(ComponentEnum::OL, ['ordered', 'inside'], [
            self::item('Create an account'),
            self::item('Choose a workspace'),
            self::item('Invite your team'),
        ]);
    }

    public static function nested(): BackendComponent
    {
        $nested = ComponentFactory::make(ComponentEnum::UL)
            ->setThemes([
                'lists' => ['unordered', 'inside'],
                'padding' => ['left-sm'],
            ])
            ->setContents([
                self::item('Nested item one'),
                self::item('Nested item two'),
            ]);

        $parent = ComponentFactory::make(ComponentEnum::LI)
            ->setThemes([
                'text' => 'sm',
                'color' => ['default', 'default-dark'],
                'padding' => ['bottom-xs'],
            ])
            ->setContents(['Parent item', $nested]);

        return self::list(ComponentEnum::UL, ['unordered', 'inside'], [
            self::item('First item'),
            $parent,
        ]);
    }

    public static function unstyled(): BackendComponent
    {
        return self::list(ComponentEnum::UL, ['none'], [
            self::linkItem('Dashboard'),
            self::linkItem('Reports'),
            self::linkItem('Settings'),
        ]);
    }

    public static function divided(): BackendComponent
    {
        return self::list(ComponentEnum::UL, ['none'], [
            self::dividedItem('First row'),
            self::dividedItem('Second row'),
            self::dividedItem('Third row'),
        ]);
    }

    /**
     * @param  string|array<int|string, string>  $lists
     * @param  array<int, BackendComponent>  $items
     */
    private static function list(ComponentEnum $type, string|array $lists, array $items): BackendComponent
    {
        return ComponentFactory::make($type)
            ->setThemes([
                'lists' => $lists,
                'padding' => ['left-sm'],
            ])
            ->setContents($items);
    }

    private static function item(string $text): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::LI)
            ->setContent($text)
            ->setThemes([
                'text' => 'sm',
                'color' => ['default', 'default-dark'],
                'padding' => ['bottom-xs'],
            ]);
    }

    private static function linkItem(string $label): BackendComponent
    {
        $link = ComponentFactory::make(ComponentEnum::LINK)
            ->setContent($label)
            ->setAttribute('href', '#')
            ->setThemes([
                'color' => ['info', 'info-dark'],
                'text' => 'underline',
            ]);

        return ComponentFactory::make(ComponentEnum::LI)
            ->setContent($link)
            ->setThemes([
                'padding' => ['bottom-xs'],
            ]);
    }

    private static function dividedItem(string $text): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::LI)
            ->setContent($text)
            ->setThemes([
                'text' => 'sm',
                'color' => ['default', 'default-dark'],
                'border' => 'bottom-sm',
                'padding' => ['x-sm', 'y-xs'],
            ]);
    }
}
