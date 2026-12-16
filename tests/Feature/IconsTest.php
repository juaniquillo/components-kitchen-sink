<?php

declare(strict_types=1);

use App\DesignSystem\Icons;

it('builds maskable theme icons', function () {
    $directory = sys_get_temp_dir().'/theme-icons-'.uniqid();

    Icons::build($directory);

    foreach (Icons::FILES as $file) {
        $svg = file_get_contents($directory.'/'.$file);

        expect($svg)
            ->toContain('<svg')
            ->toContain('viewBox="0 0 24 24"')
            ->not->toContain('#');
    }
});

it('commits the built icons without drift', function () {
    $directory = sys_get_temp_dir().'/theme-icons-'.uniqid();

    Icons::build($directory);

    foreach (Icons::FILES as $file) {
        $committed = resource_path('icons/'.$file);

        expect(file_exists($committed))->toBeTrue()
            ->and(file_get_contents($directory.'/'.$file))->toBe(file_get_contents($committed));
    }
});
