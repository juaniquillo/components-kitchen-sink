<?php

declare(strict_types=1);

use App\DesignSystem\ClientLogos;

it('builds maskable client logos', function () {
    $directory = sys_get_temp_dir().'/client-logos-'.uniqid();

    ClientLogos::build($directory);

    foreach (ClientLogos::FILES as $file) {
        $svg = file_get_contents($directory.'/'.$file);

        expect($svg)
            ->toContain('<svg')
            ->toContain('viewBox="0 0 24 24"')
            ->not->toContain('#');
    }
});

it('fills half the meridian and the copperline mark', function () {
    $directory = sys_get_temp_dir().'/client-logos-'.uniqid();

    ClientLogos::build($directory);

    // Meridian pairs a solid lower half with its stroked ring.
    expect(file_get_contents($directory.'/meridian.svg'))
        ->toContain('<path')
        ->toContain('fill="black"')
        ->toContain('fill="none"');

    // Copperline is the heavy mark in the row.
    expect(file_get_contents($directory.'/copperline.svg'))
        ->toContain('<polygon')
        ->toContain('fill="black"');
});

it('commits the built logos without drift', function () {
    foreach (ClientLogos::FILES as $file) {
        $committed = resource_path('logos/'.$file);

        expect(file_exists($committed))->toBeTrue();

        $directory = sys_get_temp_dir().'/client-logos-'.uniqid();

        ClientLogos::build($directory);

        expect(file_get_contents($directory.'/'.$file))->toBe(file_get_contents($committed));
    }
});
