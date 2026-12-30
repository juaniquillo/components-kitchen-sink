<?php

declare(strict_types=1);

use App\Components\Groups\Wirekit\WirekitModals;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

it('renders the modal and alert dialog examples', function () {
    $group = new WirekitModals;

    expect($group->name())->toBe('WireKit Modals')
        ->and($group->items())->toHaveCount(2);

    foreach ($group->items() as $item) {
        expect($item)->toBeInstanceOf(BackendComponent::class)
            ->and($item->toHtml())->not->toBe('');
    }
});

it('renders the modal trigger slot outside the dialog', function () {
    $html = WirekitModals::modal()->toHtml();

    expect($html)
        ->toContain('Open modal')
        ->toContain('Edit profile')
        ->toContain('Make changes below.')
        ->toContain('Update your profile details and save the changes.')
        ->toContain('x-on:click="close()"')
        ->and(strpos($html, 'Open modal'))->toBeLessThan(strpos($html, '<template'));
});

it('renders the alert dialog trigger slot and actions', function () {
    expect(WirekitModals::alertDialog()->toHtml())
        ->toContain('Delete account')
        ->toContain('Are you sure?')
        ->toContain('Deleting your account is permanent.')
        ->toContain('role="alertdialog"')
        ->toContain('data-wk-alert-cancel')
        ->toContain('x-on:click="dismissOverlay()"');
});
