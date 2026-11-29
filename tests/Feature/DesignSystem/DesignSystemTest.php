<?php

declare(strict_types=1);

it('serves the design system page', function () {
    $response = $this->get('/design-system');

    $response->assertOk()
        ->assertSee('Design System', false)
        ->assertSee('Buttons', false)
        ->assertSee('Base Dark', false);
});

it('lists the bundled designs and marks the requested one', function () {
    $html = $this->get('/design-system/base-dual')->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    $labels = [];

    // The dashboard and landing links carry a design too, so the query
    // scopes to the switcher chips rather than every design link.
    foreach ($xpath->query('//a[contains(@href, "/design-system/") and not(contains(@href, "/dashboard")) and not(contains(@href, "/landing"))]') as $link) {
        $labels[] = trim($link->textContent);
    }

    expect($labels)->toBe(['Base', 'Base Dark', 'Base Dual', 'Classic', 'Soft']);

    $active = $xpath->query('//a[contains(@href, "/design-system/base-dual")]')->item(0);

    expect($active)->toBeInstanceOf(DOMElement::class)
        ->and($active->getAttribute('aria-current'))->toBe('page')
        ->and($active->getAttribute('class'))->toContain('nav-item');
});

it('switches designs through the path', function () {
    $this->get('/design-system/base')->assertOk();
    $this->get('/design-system/base-dark')->assertOk();
    $this->get('/design-system/base-dual')->assertOk();
});

it('redirects the old query-string addresses', function () {
    $this->get('/design-system?design=classic')->assertRedirect('/design-system/classic');
    $this->get('/design-system/dashboard')->assertRedirect('/design-system/classic/dashboard');
    $this->get('/design-system/landing')->assertRedirect('/design-system/classic/landing');
});

it('rejects unknown designs', function () {
    $this->get('/design-system/nope')->assertNotFound();
});

it('keeps the gallery addressable for assistive technology', function () {
    $html = $this->get('/design-system')->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    $gallery = $xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " design-system ")]')->item(0);

    expect($gallery)->toBeInstanceOf(DOMElement::class);

    $ids = [];

    foreach ($xpath->query('.//*[@id]', $gallery) as $element) {
        $ids[] = $element->getAttribute('id');
    }

    expect($ids)->toBe(array_values(array_unique($ids)));

    // A label associates either by for or by wrapping the control.
    foreach ($xpath->query('.//label', $gallery) as $label) {
        $for = $label->getAttribute('for');
        $wraps = $xpath->query('.//input|.//select|.//textarea', $label)->length > 0;

        expect($for !== '' || $wraps)->toBeTrue();

        if ($for !== '') {
            expect($xpath->query('.//*[@id="'.$for.'"]', $gallery)->length)->toBe(1);
        }
    }

    // Every control needs a name: a label pointing at it, a wrapping label,
    // or an aria-label (or aria-labelledby that resolves).
    foreach ($xpath->query('.//input|.//select|.//textarea', $gallery) as $input) {
        $id = $input->getAttribute('id');

        $named = $input->getAttribute('aria-label') !== ''
            || ($id !== ''
                && $xpath->query('.//label[@for="'.$id.'"]', $gallery)->length === 1)
            || $xpath->query('.//*[@id="'.$input->getAttribute('aria-labelledby').'"]', $gallery)->length === 1
            || $xpath->query('ancestor::label', $input)->length === 1;

        expect($named)->toBeTrue();
    }

    // A describedby that points nowhere is the same silent failure as a
    // label without its for.
    foreach ($xpath->query('.//*[@aria-describedby]', $gallery) as $element) {
        foreach (preg_split('/\s+/', trim($element->getAttribute('aria-describedby'))) ?: [] as $token) {
            expect($xpath->query('.//*[@id="'.$token.'"]', $gallery)->length)->toBe(1);
        }
    }
});
