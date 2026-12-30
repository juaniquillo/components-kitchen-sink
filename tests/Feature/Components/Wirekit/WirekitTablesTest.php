<?php

declare(strict_types=1);

use App\Components\Groups\Wirekit\WirekitTables;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

it('renders every table example', function () {
    $group = new WirekitTables;

    expect($group->name())->toBe('WireKit Tables')
        ->and($group->items())->toHaveCount(2);

    foreach ($group->items() as $item) {
        expect($item)->toBeInstanceOf(BackendComponent::class)
            ->and($item->toHtml())->toContain('<table');
    }
});

it('renders table rows and component cells', function () {
    expect(WirekitTables::basic()->toHtml())
        ->toContain('INV-1042')
        ->toContain('Paid')
        ->toContain('1,240.00')
        ->and(WirekitTables::withBadges()->toHtml())
        ->toContain('data-status="paid"')
        ->toContain('wk-badge')
        ->toContain('Overdue');
});
