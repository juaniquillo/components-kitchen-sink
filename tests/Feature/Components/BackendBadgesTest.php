<?php

declare(strict_types=1);

use App\Components\Groups\BackendComponent\BackendBadges;

it('renders each solid badge family with its theme', function () {
    $badges = [
        'default' => ['Default', 'bg-blue-700', 'text-white'],
        'secondary' => ['Secondary', 'bg-gray-700', 'text-white'],
        'error' => ['Error', 'bg-red-700', 'text-white'],
        'success' => ['Success', 'bg-teal-100', 'dark:bg-teal-700', 'text-teal-900', 'dark:text-teal-100'],
        'warning' => ['Warning', 'bg-yellow-300', 'text-black'],
        'info' => ['Info', 'bg-cyan-600', 'text-white'],
        'secondaryLight' => ['Secondary Light', 'bg-gray-500', 'text-white'],
    ];

    foreach ($badges as $method => $expected) {
        $html = (string) $this->blade('{{ $badge }}', ['badge' => BackendBadges::{$method}()]);

        foreach ($expected as $fragment) {
            expect($html)->toContain($fragment);
        }

        expect($html)->toContain('inline-flex')
            ->toContain('text-xs')
            ->toContain('px-2 py-1')
            ->toContain('rounded-full')
            ->toContain('font-medium');
    }
});

it('renders outline and status badges', function () {
    $outline = (string) $this->blade('{{ $badges }}', ['badges' => BackendBadges::outline()]);

    expect($outline)->toContain('Default')
        ->toContain('Secondary')
        ->toContain('Error')
        ->toContain('Success')
        ->toContain('Warning')
        ->toContain('Info')
        ->toContain('inline-flex')
        ->toContain('text-xs')
        ->toContain('border')
        ->toContain('border-solid')
        ->toContain('text-red-600')
        ->toContain('dark:text-red-400');

    $status = (string) $this->blade('{{ $badges }}', ['badges' => BackendBadges::status()]);

    expect($status)->toContain('Online')
        ->toContain('Away')
        ->toContain('Offline')
        ->toContain('inline-flex')
        ->toContain('items-center')
        ->toContain('gap-1')
        ->toContain('w-2 h-2')
        ->toContain('border-gray-200')
        ->toContain('dark:border-gray-700')
        ->toContain('bg-teal-100')
        ->toContain('bg-yellow-300')
        ->toContain('bg-red-700');
});

it('renders pill, rounded and bordered badge variations', function () {
    $html = (string) $this->blade('{{ $badges }}', ['badges' => BackendBadges::variations()]);

    expect($html)->toContain('Pill')
        ->toContain('Rounded')
        ->toContain('Bordered')
        ->toContain('rounded-full')
        ->toContain('rounded-md')
        ->toContain('rounded-sm')
        ->toContain('border-solid')
        ->toContain('border-gray-200')
        ->toContain('dark:border-gray-700');
});
