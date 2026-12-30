<?php

declare(strict_types=1);

use App\Components\Groups\Wirekit\WirekitCards;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

it('renders every card example', function () {
    $group = new WirekitCards;

    expect($group->name())->toBe('WireKit Cards')
        ->and($group->items())->toHaveCount(5);

    foreach ($group->items() as $item) {
        expect($item)->toBeInstanceOf(BackendComponent::class)
            ->and($item->toHtml())->toContain('wk-card');
    }
});

it('renders composed card sections and surfaces', function () {
    expect(WirekitCards::withFooter()->toHtml())
        ->toContain('Invoice #1042')
        ->toContain('View invoice')
        ->and(WirekitCards::elevated()->toHtml())->toContain('Monthly report')
        ->and(WirekitCards::flat()->toHtml())->toContain('Workspace settings')
        ->and(WirekitCards::linked()->toHtml())
        ->toContain('href="#cards"')
        ->toContain('Billing');
});
