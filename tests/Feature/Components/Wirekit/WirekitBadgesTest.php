<?php

declare(strict_types=1);

use App\Components\Groups\Wirekit\WirekitBadges;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

it('renders every badge example', function () {
    $group = new WirekitBadges;

    expect($group->name())->toBe('WireKit Badges')
        ->and($group->items())->toHaveCount(10);

    foreach ($group->items() as $item) {
        expect($item)->toBeInstanceOf(BackendComponent::class)
            ->and($item->toHtml())->not->toBe('');
    }
});

it('renders badge intents and accents', function () {
    expect(WirekitBadges::success()->toHtml())->toContain('Paid')
        ->and(WirekitBadges::warning()->toHtml())->toContain('Pending')
        ->and(WirekitBadges::danger()->toHtml())->toContain('Failed')
        ->and(WirekitBadges::withDot()->toHtml())->toContain('Online')
        ->and(WirekitBadges::withIcon()->toHtml())->toContain('Verified');
});
