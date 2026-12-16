<?php

declare(strict_types=1);

use App\Builder\Contracts\BuilderNode;
use App\Builder\Support\WorkspaceRepository;

it('shows the theme switch as labelled icon buttons', function () {
    $html = $this->get('/')->assertOk()->getContent();

    expect($html)
        ->toContain('data-appearance-group')
        ->toContain('data-appearance="light"')
        ->toContain('data-appearance="system"')
        ->toContain('data-appearance="dark"')
        ->toContain('aria-label="Light"')
        ->toContain('aria-label="Auto"')
        ->toContain('aria-label="Dark"')
        ->toContain('nav-icon--sun')
        ->toContain('nav-icon--auto')
        ->toContain('nav-icon--moon')
        ->toContain('theme-switch__button');
});

it('shows the theme switch on a page with replaced assets', function () {
    // The Bootstrap group replaces app.css with its own bundle; the switch
    // ships its own entries so it renders there too.
    $html = $this->get('/components/bootstrap')->assertOk()->getContent();

    expect($html)
        ->toContain('data-appearance-group')
        ->toContain('data-appearance="system"');
});

it('keeps the switch identical on every design and example', function () {
    // The toggle is page chrome, not a design component: the dashboard and
    // landing buttons must render byte-identical classes in every design.
    $classes = function (string $html): array {
        $dom = new DOMDocument;
        @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

        $xpath = new DOMXPath($dom);
        $found = [];

        foreach ($xpath->query('//*[@data-appearance]') as $button) {
            $found[] = $button->getAttribute('class');
        }

        return $found;
    };

    $classicDashboard = $classes($this->get('/design-system/classic/dashboard')->assertOk()->getContent());
    $softDashboard = $classes($this->get('/design-system/soft/dashboard')->assertOk()->getContent());
    $landing = $classes($this->get('/design-system/classic/landing')->assertOk()->getContent());

    expect($classicDashboard)->toHaveCount(3)
        ->and($softDashboard)->toBe($classicDashboard)
        ->and($landing)->toBe($classicDashboard)
        ->and($classicDashboard[0])->toContain('theme-switch__button');
});

it('hides the theme switch where its script cannot load', function () {
    // The builder disables local assets, so the toggle script never runs
    // there and the buttons stay out of the nav.
    $id = (new WorkspaceRepository)->create(
        WorkspaceRepository::DEFAULT_NAME,
        BuilderNode::tree('n1', 'div'),
    );

    $html = $this->get('/builder/'.$id)->assertOk()->getContent();

    expect($html)->not->toContain('data-appearance-group');
});
