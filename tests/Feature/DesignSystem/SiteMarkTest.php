<?php

declare(strict_types=1);

use App\DesignSystem\SiteMark;

it('builds a maskable site mark', function () {
    $directory = sys_get_temp_dir().'/site-mark-'.uniqid();

    SiteMark::build($directory);

    $svg = file_get_contents($directory.'/kitchen-sink.svg');

    expect($svg)
        ->toContain('<svg')
        ->toContain('viewBox="0 0 24 24"')
        ->not->toContain('#');
});

it('commits the built site mark without drift', function () {
    foreach (SiteMark::FILES as $file) {
        $committed = resource_path('site/'.$file);

        expect(file_exists($committed))->toBeTrue();

        $directory = sys_get_temp_dir().'/site-mark-'.uniqid();

        SiteMark::build($directory);

        expect(file_get_contents($directory.'/'.$file))->toBe(file_get_contents($committed));
    }
});

it('locks the site up without Acme paint', function () {
    $html = SiteMark::lockup('Components Kitchen Sink')->toHtml();

    expect($html)
        ->toContain('Components Kitchen Sink')
        ->toContain('mark-site')
        ->not->toContain('mark-brand')
        ->not->toContain('bg-brand')
        ->not->toContain('acme-mark');
});
