<?php

declare(strict_types=1);

use App\Components\Groups\Wirekit\WirekitButtons;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

it('renders every button example', function () {
    $group = new WirekitButtons;

    expect($group->name())->toBe('WireKit Buttons')
        ->and($group->items())->toHaveCount(10);

    foreach ($group->items() as $item) {
        expect($item)->toBeInstanceOf(BackendComponent::class)
            ->and($item->toHtml())->toContain('<button');
    }
});

it('renders button variants and states', function () {
    expect(WirekitButtons::primary()->toHtml())->toContain('Save changes')
        ->and(WirekitButtons::danger()->toHtml())->toContain('Delete')
        ->and(WirekitButtons::loading()->toHtml())->toContain('Saving')
        ->and(substr_count(WirekitButtons::buttonGroup()->toHtml(), '<button'))->toBe(3);
});

it('renders button icon slots', function () {
    expect(substr_count(WirekitButtons::iconSlots()->toHtml(), '<svg'))->toBe(2);

    $accumulated = WirekitButtons::accumulatedIconSlot()->toHtml();

    expect($accumulated)
        ->toContain('Publish')
        ->and(substr_count($accumulated, '<svg'))->toBe(2);
});
