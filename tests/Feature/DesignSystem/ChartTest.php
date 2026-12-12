<?php

declare(strict_types=1);

use App\DesignSystem\Examples\Chart;
use Juaniquillo\BackendDesignSystem\Designs\Design;

function barsChart(?string $height = 'h-40'): DOMElement
{
    $svg = Chart::bars(
        app(Design::class),
        values: [4.1, 4.4, 3.9],
        labels: ['J', 'F', 'M'],
        label: 'Monthly revenue',
        height: $height,
    );

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$svg->toHtml().'</body></html>');

    $chart = (new DOMXPath($dom))->query('//svg')->item(0);

    expect($chart)->toBeInstanceOf(DOMElement::class);

    return $chart;
}

it('sizes the bar chart from the height utility by default', function () {
    $chart = barsChart();

    expect($chart->getAttribute('class'))->toBe('h-40 w-full')
        ->and($chart->getAttribute('role'))->toBe('img')
        ->and($chart->getAttribute('aria-label'))->toBe('Monthly revenue');
});

it('lets the bar chart take the full width without a height utility', function () {
    // A null height means "no constraint": the viewBox ratio sizes the
    // chart while it fills the container's width.
    $chart = barsChart(null);

    expect($chart->getAttribute('class'))->toBe('w-full')
        ->and($chart->getAttribute('class'))->not->toContain('h-')
        ->and($chart->getAttribute('aria-label'))->toBe('Monthly revenue');
});
