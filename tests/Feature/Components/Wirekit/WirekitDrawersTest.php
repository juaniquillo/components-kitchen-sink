<?php

declare(strict_types=1);

use App\Components\Groups\Wirekit\WirekitDrawers;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

it('renders the drawers with their standalone triggers', function () {
    $group = new WirekitDrawers;

    expect($group->name())->toBe('WireKit Drawers')
        ->and($group->items())->toHaveCount(2);

    foreach ($group->items() as $item) {
        expect($item)->toBeInstanceOf(BackendComponent::class)
            ->and($item->toHtml())->toContain('wk-drawer');
    }

    expect(WirekitDrawers::drawer()->toHtml())
        ->toContain('Open drawer')
        ->toContain('Drawer with standalone trigger')
        ->toContain('wirekit-slot-drawer')
        ->and(WirekitDrawers::leftDrawer()->toHtml())
        ->toContain('Open left drawer')
        ->toContain('Left drawer')
        ->toContain('wirekit-slot-drawer-left')
        ->toContain('wk-drawer-panel-left');
});
