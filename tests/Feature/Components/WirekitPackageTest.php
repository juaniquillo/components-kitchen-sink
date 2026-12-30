<?php

declare(strict_types=1);

use Juaniquillo\WirekitBackendComponents\Factories\WirekitComponentFactory;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

it('renders wirekit components through the backend component factory', function () {
    $button = WirekitComponentFactory::make(WirekitComponentEnum::BUTTON)
        ->setContent('Save changes');

    expect($button)
        ->toBeInstanceOf(WirekitBackendComponent::class)
        ->and($button->toHtml())
        ->toContain('<button')
        ->toContain('Save changes')
        ->toContain('wk-button');
});

it('renders wirekit icons with the heroicons set', function () {
    $icon = WirekitComponentFactory::make(WirekitComponentEnum::ICON)
        ->setAttribute('name', 'check');

    expect($icon->toHtml())
        ->toContain('<svg')
        ->toContain('data-slot="icon"');
});

it('loads wirekit assets before livewire on app pages', function () {
    $html = $this->get('/')->assertOk()->getContent();

    $wirekitScript = strpos($html, '/vendor/wirekit/wirekit.js');
    $livewireScript = strpos($html, '<!-- Livewire Scripts -->');

    expect($html)
        ->toContain('vendor/wirekit/wirekit.min.css')
        ->and($wirekitScript)->not->toBeFalse()
        ->and($livewireScript)->not->toBeFalse()
        ->and($wirekitScript)->toBeLessThan($livewireScript);
});
