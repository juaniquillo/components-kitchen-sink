<?php

declare(strict_types=1);

namespace App\Components\Groups\Wirekit;

use App\Components\Contracts\Component;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\Factories\ComponentFactory;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;
use Juaniquillo\WirekitBackendComponents\Factories\WirekitComponentFactory;
use Juaniquillo\WirekitBackendComponents\Utils\WirekitOverlayUtil;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

class WirekitDrawers implements Component
{
    use IsGroup;

    public const NAME = 'WireKit Drawers';

    public function items(): array
    {
        return [
            self::drawer(),
            self::leftDrawer(),
        ];
    }

    public function options(): GroupOptions
    {
        return new GroupOptions;
    }

    public static function drawer(): BackendComponent
    {
        return self::compose(
            name: 'wirekit-slot-drawer',
            trigger: 'Open drawer',
            title: 'Drawer with standalone trigger',
            content: 'The drawer has no trigger slot; its standalone trigger names it with `for`.',
        );
    }

    public static function leftDrawer(): BackendComponent
    {
        return self::compose(
            name: 'wirekit-slot-drawer-left',
            trigger: 'Open left drawer',
            title: 'Left drawer',
            content: 'This drawer opens from the left edge with `position="left"`.',
            position: 'left',
        );
    }

    private static function compose(string $name, string $trigger, string $title, string $content, ?string $position = null): BackendComponent
    {
        $triggerComponent = WirekitComponentFactory::make(WirekitComponentEnum::DRAWER_TRIGGER)
            ->setAttribute('for', $name)
            ->setContent($trigger);

        $drawer = WirekitOverlayUtil::make(
            root: WirekitComponentEnum::DRAWER,
            content: $content,
            title: $title,
        )->getComponent();

        $drawer->setAttribute('name', $name);

        if ($position !== null) {
            $drawer->setAttribute('position', $position);
        }

        return ComponentFactory::make(ComponentEnum::COLLECTION)
            ->setContents([$triggerComponent, $drawer]);
    }
}
