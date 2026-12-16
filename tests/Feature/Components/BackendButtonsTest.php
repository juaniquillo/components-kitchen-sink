<?php

declare(strict_types=1);

use App\Components\Groups\BackendComponent\BackendButtons;

it('renders the default button variations', function () {
    $html = (string) $this->blade('{{ $buttons }}', ['buttons' => BackendButtons::default()]);

    expect($html)->toContain('Default Button')
        ->toContain('bg-blue-700')
        ->toContain('text-white')
        ->toContain('py-2 px-4')
        ->toContain('Compact Button')
        ->toContain('py-1 px-2')
        ->toContain('Rounded Button')
        ->toContain('rounded-md');
});

it('renders each solid action with its theme', function () {
    $actions = [
        'secondary' => ['Secondary Button', 'bg-gray-700', 'text-white'],
        'error' => ['Error Button', 'bg-red-700', 'text-white'],
        'success' => ['Success Button', 'bg-green-700', 'text-white'],
        'info' => ['Info Button', 'bg-cyan-600', 'text-white'],
        'warning' => ['Warning Button', 'bg-yellow-300', 'text-black'],
        'secondaryLight' => ['Secondary Light Button', 'bg-gray-500', 'text-white'],
    ];

    foreach ($actions as $method => [$label, $background, $text]) {
        $html = (string) $this->blade('{{ $button }}', ['button' => BackendButtons::{$method}()]);

        expect($html)->toContain($label)
            ->toContain($background)
            ->toContain($text)
            ->toContain('type="button"');
    }
});

it('renders the lighter and link action families', function () {
    $lighter = (string) $this->blade('{{ $buttons }}', ['buttons' => BackendButtons::lighter()]);

    expect($lighter)->toContain('Success Lighter Button')->toContain('bg-green-200')
        ->toContain('Warning Lighter Button')->toContain('bg-yellow-200')
        ->toContain('Secondary Lighter Button')->toContain('bg-gray-200')
        ->toContain('text-black');

    $links = (string) $this->blade('{{ $buttons }}', ['buttons' => BackendButtons::links()]);

    expect($links)->toContain('Link Button')->toContain('text-blue-500')
        ->toContain('Error Link Button')->toContain('text-red-500')
        ->toContain('Success Link Button')->toContain('text-green-500')
        ->toContain('Secondary Link Button')->toContain('text-gray-500')
        ->toContain('Info Link Button')->toContain('text-cyan-500')
        ->toContain('Warning Link Button')->toContain('text-yellow-700')
        ->not->toContain('text-white');
});

it('renders the sizing, radius and disabled variations', function () {
    $html = (string) $this->blade('{{ $buttons }}', ['buttons' => BackendButtons::variations()]);

    expect($html)->toContain('Medium Button')->toContain('py-1 px-3')
        ->toContain('Big Button')->toContain('py-4 px-5')
        ->toContain('Pill Button')->toContain('rounded-full')
        ->toContain('Disabled Button')->toContain('disabled="disabled"');
});
