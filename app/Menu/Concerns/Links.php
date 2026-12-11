<?php

declare(strict_types=1);

namespace App\Menu\Concerns;

use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\Factories\LocalThemeComponentFactory;
use Juaniquillo\BaseBackendComponent\Contracts\CompoundComponent;

trait Links
{
    /**
     * Render the links as small chips; a link whose key matches the
     * current one carries the active state.
     */
    public static function makeLinks(?string $current = null): CompoundComponent
    {
        $listItems = [];

        foreach (self::items() as $link) {
            $listItems[] = self::getLinksListItem($link, $current);
        }

        return self::getLinksList($listItems);
    }

    /** @param array<int, CompoundComponent> $items */
    public static function getLinksList(array $items): CompoundComponent
    {
        return LocalThemeComponentFactory::make(ComponentEnum::DIV)
            ->setContents($items)
            ->setAttribute('class', 'mt-sm display-flex flex-center flex-gap-sm flex-wrap p-sm');
    }

    public static function getLinksListItem(array $link, ?string $current = null): CompoundComponent
    {
        // Compare keys, not URLs: /components resolves to the backend
        // group, while its explicit address carries the group segment.
        $isCurrent = isset($link['key']) && $link['key'] === $current;

        $component = LocalThemeComponentFactory::make(ComponentEnum::LINK)
            ->setAttribute('href', $link['route'])
            ->setContent($link['name'])
            ->setThemes(['nav' => $isCurrent ? 'current-sm' : 'item-sm']);

        if ($isCurrent) {
            $component->setAttribute('aria-current', 'page');
        }

        return $component;
    }

    /** @return array<array{key?: string, name: string, route: string}> */
    public static function items(): array
    {
        return [];
    }
}
