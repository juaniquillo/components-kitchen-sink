<?php

declare(strict_types=1);

use App\Components\Groups\Slate\SlateDropDownMenu;

it('has the correct NAME constant', function () {
    expect(SlateDropDownMenu::NAME)->toBe('Slate Drop Down Menus');
});

it('returns 1 dropdown menu variant', function () {
    expect((new SlateDropDownMenu)->items())->toHaveCount(1);
});

it('returns default options', function () {
    $options = (new SlateDropDownMenu)->options();

    expect($options->container->disableFlex)->toBeFalse()
        ->and($options->container->flexColumn)->toBeFalse()
        ->and($options->container->flexGap)->toBe('flex-gap-sm');
});

it('renders a dropdown menu with trigger and items', function () {
    $html = (string) $this->blade('{{ $menu }}', ['menu' => SlateDropDownMenu::simple()]);

    expect($html)->toContain('data-slot="dropdown-menu"')
        ->toContain('data-slot="dropdown-menu-trigger"')
        ->toContain('data-slot="button"')
        ->toContain('Open')
        ->toContain('data-slot="dropdown-menu-content"')
        ->toContain('role="menu"')
        ->toContain('w-48')
        ->toContain('data-slot="dropdown-menu-label"')
        ->toContain('My Account')
        ->toContain('data-slot="dropdown-menu-separator"')
        ->toContain('role="separator"')
        ->toContain('data-slot="dropdown-menu-item"')
        ->toContain('Profile')
        ->toContain('Billing')
        ->toContain('Settings')
        ->toContain('text-destructive')
        ->toContain('Log out');
});
