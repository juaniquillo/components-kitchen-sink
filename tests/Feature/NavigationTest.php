<?php

declare(strict_types=1);

it('marks the current section in the site nav', function () {
    $home = $this->get('/')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$home.'</body></html>');

    $xpath = new DOMXPath($dom);
    $current = $xpath->query('//nav//a[@aria-current="page"]');

    expect($current->length)->toBe(1)
        ->and(trim($current->item(0)->textContent))->toBe('Home');

    // A section page marks its own entry: the bootstrap group lives under
    // /components, so Components stays current there.
    $group = $this->get('/components/bootstrap')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$group.'</body></html>');

    $xpath = new DOMXPath($dom);
    $current = $xpath->query('//nav//a[@aria-current="page"]');

    expect($current->length)->toBe(1)
        ->and(trim($current->item(0)->textContent))->toBe('Components');
});

it('shares one chrome language across nav, chips and toggle', function () {
    $html = $this->get('/design-system')->assertOk()->getContent();

    expect($html)
        ->toContain('nav-item')
        ->toContain('aria-current="page"')
        ->toContain('data-appearance-group')
        ->toContain('theme-switch__button')
        ->not->toContain('text-blue-500 underline');
});

it('paints the site chrome zinc', function () {
    $html = $this->get('/')->assertOk()->getContent();

    expect($html)->toContain('<body class="site-body">');
});

it('keeps the chrome in plain shared CSS', function () {
    // Unlayered page rules beat layered Tailwind utilities, so the chrome
    // lives outside any cascade layer: shared.css is imported by every
    // bundle, including the ones that replace app.css.
    $css = file_get_contents(resource_path('css/shared.css'));

    expect($css)
        ->toContain('.site-body')
        ->toContain('.example-header')
        ->toContain('.example-header__inner')
        ->toContain('.nav-item')
        ->toContain('.theme-switch__button')
        ->toContain('.dashboard-menu-button')
        ->toContain('.nav-icon--sun');

    // The native dialog's UA max-height wins over height, so the side
    // sheet must clear it or it stops short of the bottom edge.
    expect($css)
        ->toContain('.dashboard-menu-panel')
        ->toContain('max-height: none')
        ->toContain('height: 100dvh');

    // The bell carries an absolutely positioned count, so it is drawn a
    // step larger than the other nav glyphs.
    expect($css)
        ->toMatch('/\.nav-icon--bell\s*\{[^}]*width:\s*20px/s')
        ->toMatch('/\.nav-icon--bell\s*\{[^}]*height:\s*20px/s');

    // Brand marks live in a real CSS file with relative URLs, so Vite
    // bundles them in dev and build instead of leaving absolute paths.
    expect($css)
        ->toContain('.mark-brand')
        ->toContain('url(../brand/acme-mark.svg)')
        ->toContain('url(../logos/meridian.svg)')
        ->toContain('url(../site/kitchen-sink.svg)');
});
