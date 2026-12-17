<?php

declare(strict_types=1);

use App\Components\Groups\BackendComponent\BackendAlerts;

it('renders each semantic alert with its theme', function () {
    $alerts = [
        'info' => ['A new update is available.', 'bg-cyan-600', 'text-white'],
        'success' => ['Your changes have been saved.', 'bg-teal-100', 'dark:bg-teal-700', 'text-teal-900', 'dark:text-teal-100'],
        'warning' => ['Please review the highlighted fields.', 'bg-yellow-300', 'text-black'],
        'error' => ['Something went wrong. Try again.', 'bg-red-700', 'text-white'],
    ];

    foreach ($alerts as $method => $expected) {
        $html = (string) $this->blade('{{ $alert }}', ['alert' => BackendAlerts::{$method}()]);

        foreach ($expected as $fragment) {
            expect($html)->toContain($fragment);
        }

        expect($html)->toContain('border-solid')
            ->toContain('rounded-md')
            ->toContain('p-4');
    }
});

it('renders alerts with a title and body', function () {
    $html = (string) $this->blade('{{ $alerts }}', ['alerts' => BackendAlerts::withTitle()]);

    expect($html)->toContain('<strong')
        ->toContain('Heads up')
        ->toContain('Your trial ends in three days.')
        ->toContain('Saved')
        ->toContain('Your changes are live.')
        ->toContain('Careful')
        ->toContain('Failed')
        ->toContain('<p')
        ->toContain('font-semibold')
        ->toContain('text-sm');
});

it('renders the lighter alert variants', function () {
    $html = (string) $this->blade('{{ $alerts }}', ['alerts' => BackendAlerts::lighter()]);

    expect($html)->toContain('Everything is up to date.')
        ->toContain('bg-green-200')
        ->toContain('dark:bg-green-800')
        ->toContain('Check the warning details.')
        ->toContain('bg-yellow-200')
        ->toContain('dark:bg-yellow-800')
        ->toContain('No new notifications.')
        ->toContain('bg-gray-200')
        ->toContain('dark:bg-gray-700')
        ->toContain('text-black')
        ->toContain('dark:text-white')
        ->not->toContain('hover:bg-green-300')
        ->not->toContain('focus:ring-green-300')
        ->not->toContain('duration-150');
});
