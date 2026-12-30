<?php

declare(strict_types=1);

use App\Components\Groups\Wirekit\WirekitAccordions;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

it('renders every accordion example', function () {
    $group = new WirekitAccordions;

    expect($group->name())->toBe('WireKit Accordions')
        ->and($group->items())->toHaveCount(2);

    foreach ($group->items() as $item) {
        expect($item)->toBeInstanceOf(BackendComponent::class)
            ->and($item->toHtml())->not->toBe('');
    }
});

it('renders single and multiple mode accordions', function () {
    expect(WirekitAccordions::single()->toHtml())
        ->toContain('Shipping')
        ->toContain('Returns')
        ->toContain('Warranty')
        ->and(WirekitAccordions::multiple()->toHtml())
        ->toContain('Billing address')
        ->toContain('Payment method');
});
