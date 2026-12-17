<?php

declare(strict_types=1);

use App\Components\Groups\BackendComponent\BackendForms;

it('renders a login form without csrf or method spoofing', function () {
    $html = (string) $this->blade('{{ $form }}', ['form' => BackendForms::login()]);

    expect($html)->toContain('<form')
        ->toContain('action="#"')
        ->toContain('method="GET"')
        ->not->toContain('_token')
        ->not->toContain('_method')
        ->toContain('type="email"')
        ->toContain('name="login-email"')
        ->toContain('type="password"')
        ->toContain('name="login-password"')
        ->toContain('name="login-remember"')
        ->toContain('Remember me')
        ->toContain('Sign in')
        ->toContain('type="submit"')
        ->toContain('Reset')
        ->toContain('type="reset"')
        ->toContain('bg-blue-700')
        ->toContain('bg-gray-700');
});

it('renders the profile form with select, textarea, radios and checkbox', function () {
    $html = (string) $this->blade('{{ $form }}', ['form' => BackendForms::profile()]);

    expect($html)->toContain('name="profile-name"')
        ->toContain('name="profile-email"')
        ->toContain('<select')
        ->toContain('name="profile-country"')
        ->toContain('value="es"')
        ->toContain('Spain')
        ->toContain('value="fr"')
        ->toContain('France')
        ->toContain('<textarea')
        ->toContain('name="profile-bio"')
        ->toContain('<fieldset')
        ->toContain('<legend')
        ->toContain('Plan')
        ->toContain('type="radio"')
        ->toContain('name="profile-plan"')
        ->toContain('Free')
        ->toContain('Pro')
        ->toContain('name="profile-updates"')
        ->toContain('Save changes');
});

it('renders the controls showcase in a wrapping flex row', function () {
    $html = (string) $this->blade('{{ $form }}', ['form' => BackendForms::controls()]);

    expect($html)->toContain('flex')
        ->toContain('flex-row')
        ->toContain('flex-wrap')
        ->toContain('gap-3')
        ->not->toContain('grid-cols-2')
        ->toContain('name="controls-text"')
        ->toContain('name="controls-email"')
        ->toContain('name="controls-password"')
        ->toContain('name="controls-number"')
        ->toContain('name="controls-country"')
        ->toContain('name="controls-notes"')
        ->toContain('name="controls-terms"')
        ->toContain('name="controls-disabled"')
        ->toContain('Submit');
});

it('renders disabled controls and action', function () {
    $html = (string) $this->blade('{{ $form }}', ['form' => BackendForms::disabled()]);

    expect(substr_count($html, 'disabled="disabled"'))->toBe(4)
        ->and($html)->toContain('name="disabled-email"')
        ->toContain('name="disabled-bio"')
        ->toContain('name="disabled-checkbox"')
        ->toContain('Disabled action');
});
