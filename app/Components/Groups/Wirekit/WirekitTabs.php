<?php

declare(strict_types=1);

namespace App\Components\Groups\Wirekit;

use App\Components\Contracts\Component;
use App\Components\Options\ContainerOptions;
use App\Components\Options\Enums\Items;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;
use Juaniquillo\WirekitBackendComponents\Utils\WirekitTabsUtil;

class WirekitTabs implements Component
{
    use IsGroup;

    public const NAME = 'WireKit Tabs';

    public function items(): array
    {
        return [
            self::panelled(),
            self::tabBar(),
        ];
    }

    public function options(): GroupOptions
    {
        return new GroupOptions(
            container: new ContainerOptions(
                flexColumn: true,
                items: Items::Stretch,
            ),
        );
    }

    public static function panelled(): BackendComponent
    {
        return WirekitTabsUtil::make(
            tabs: [
                'overview' => [
                    'label' => 'Overview',
                    'icon' => 'dashboard',
                    'content' => 'Overview panel rendered from a named slot.',
                ],
                'billing' => [
                    'label' => 'Billing',
                    'badge' => 2,
                    'badgeIntent' => 'danger',
                    'content' => 'Billing panel rendered from a named slot.',
                ],
                'settings' => [
                    'label' => 'Settings',
                    'icon' => 'gear',
                    'content' => 'Settings panel rendered from a named slot.',
                ],
            ],
            selected: 'overview',
        )->getComponent();
    }

    public static function tabBar(): BackendComponent
    {
        return WirekitTabsUtil::make(
            tabs: [
                'overview' => [
                    'label' => 'Overview',
                    'href' => '#overview',
                ],
                'billing' => [
                    'label' => 'Billing',
                    'href' => '#billing',
                    'badge' => 2,
                    'badgeIntent' => 'danger',
                ],
                'settings' => [
                    'label' => 'Settings',
                    'href' => '#settings',
                    'disabled' => true,
                ],
            ],
            selected: 'overview',
        )->getComponent();
    }
}
