<?php

declare(strict_types=1);

use App\Components\Groups\Wirekit\WirekitForms;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

it('renders every form example', function () {
    $group = new WirekitForms;

    expect($group->name())->toBe('WireKit Forms')
        ->and($group->items())->toHaveCount(8);

    foreach ($group->items() as $item) {
        expect($item)->toBeInstanceOf(BackendComponent::class)
            ->and($item->toHtml())->not->toBe('');
    }
});

it('renders form controls and their labels', function () {
    expect(WirekitForms::input()->toHtml())
        ->toContain('Full name')
        ->toContain('As it appears on your ID.')
        ->and(WirekitForms::select()->toHtml())
        ->toContain('Country')
        ->toContain('Spain')
        ->toContain('France')
        ->and(WirekitForms::textarea()->toHtml())->toContain('Message')
        ->and(WirekitForms::checkbox()->toHtml())->toContain('Email me product updates')
        ->and(WirekitForms::radio()->toHtml())->toContain('Starter plan')
        ->and(WirekitForms::toggle()->toHtml())->toContain('Two-factor authentication')
        ->and(WirekitForms::fileUpload()->toHtml())->toContain('type="file"')
        ->and(WirekitForms::validation()->toHtml())->toContain('Enter a valid work email.');
});
