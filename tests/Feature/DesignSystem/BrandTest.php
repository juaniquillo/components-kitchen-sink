<?php

declare(strict_types=1);

use App\DesignSystem\Brand;

it('builds a maskable brand mark', function () {
    $directory = sys_get_temp_dir().'/brand-'.uniqid();

    Brand::build($directory);

    $svg = file_get_contents($directory.'/acme-mark.svg');

    expect($svg)
        ->toContain('<svg')
        ->toContain('viewBox="0 0 24 24"')
        ->not->toContain('#');
});

it('commits the built brand mark without drift', function () {
    foreach (Brand::FILES as $file) {
        $committed = resource_path('brand/'.$file);

        expect(file_exists($committed))->toBeTrue();

        $directory = sys_get_temp_dir().'/brand-'.uniqid();

        Brand::build($directory);

        expect(file_get_contents($directory.'/'.$file))->toBe(file_get_contents($committed));
    }
});

it('locks the brand up from the brand theme only', function () {
    $html = Brand::lockup()->toHtml();

    expect($html)
        ->toContain('Acme Studio')
        ->toContain('mark-brand')
        ->not->toContain('mask:url')
        ->not->toContain('bg-zinc')
        ->not->toContain('bg-slate')
        ->not->toContain('bg-indigo');
});
