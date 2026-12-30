<?php

declare(strict_types=1);

use App\Components\Groups\Wirekit\WirekitTabs;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

it('renders every tab example', function () {
    $group = new WirekitTabs;

    expect($group->name())->toBe('WireKit Tabs')
        ->and($group->items())->toHaveCount(2);

    foreach ($group->items() as $item) {
        expect($item)->toBeInstanceOf(BackendComponent::class)
            ->and($item->toHtml())->toContain('role="tablist"');
    }
});

it('renders named tab panels from slots', function () {
    $html = WirekitTabs::panelled()->toHtml();

    expect($html)
        ->toContain('Overview panel rendered from a named slot.')
        ->toContain('Billing panel rendered from a named slot.')
        ->toContain('Settings panel rendered from a named slot.')
        ->and(substr_count($html, 'role="tabpanel"'))->toBe(3)
        ->and(substr_count($html, 'role="tablist"'))->toBe(1);
});

it('renders the server-selected tab bar', function () {
    $html = WirekitTabs::tabBar()->toHtml();

    expect($html)
        ->toContain('Overview')
        ->toContain('Billing')
        ->toContain('Settings')
        ->toContain('aria-selected="true"')
        ->toContain('aria-disabled="true"');
});
