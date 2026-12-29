<?php

declare(strict_types=1);

use App\Components\RouteCollectionGroup;
use App\Cruds\CrudCollection;
use App\Emails\EmailCollection;

it('welcomes with the product on display', function () {
    $html = $this->get('/')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    // One H1 for the whole site.
    $headings = $xpath->query('//h1');

    expect($headings->length)->toBe(1)
        ->and(trim($headings->item(0)->textContent))->toBe('Every package, rendered live');

    expect($html)
        ->toContain('Components Kitchen Sink')
        ->toContain('One sink, every package')
        ->toContain('Explore the sections')
        ->toContain('href="#explore"')
        ->toContain('mark-site')
        ->toContain('bg-sink-600')
        ->toContain('The packages, live on this page')
        ->toContain('Built with the backend component packages')
        ->not->toContain('mark-brand')
        ->not->toContain('juaniquillo');

    // The taste strip proves three slices of the packages.
    foreach (['Actions', 'Status', 'Form'] as $panel) {
        expect($xpath->query('//h3[text()="'.$panel.'"]')->length)->toBe(1);
    }

    // One explore card per section, driven by the nav.
    foreach (['Components', 'Cruds', 'Emails', 'Design System', 'Builder'] as $section) {
        expect($xpath->query('//h3[text()="'.$section.'"]')->length)->toBe(1);
    }

    // The taste strip renders in base-dual: light-only base would
    // leave its headings near-black in dark mode.
    expect($html)->toContain('dark:text-zinc-100');

    // Counts are derived from the collections, never hardcoded.
    $componentGroups = array_sum(array_map(
        static fn (array $group): int => count($group['components']),
        RouteCollectionGroup::list(),
    ));

    expect($html)->toContain('>'.$componentGroups.'<')
        ->toContain('>'.count(CrudCollection::list()).'<')
        ->toContain('>'.count(EmailCollection::list()).'<')
        ->toContain('>'.count(config('backend-design-system.designs', [])).'<')
        ->toContain('By the numbers')
        ->toContain('tabular-nums')
        ->toContain('component groups')
        ->toContain('CRUD schemas')
        ->toContain('email templates')
        ->toContain('designs');

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    // One hairline between each figure, hidden where the stats stack.
    expect($xpath->query('//div[contains(@class, "opacity-15")]')->length)->toBe(3);
});
