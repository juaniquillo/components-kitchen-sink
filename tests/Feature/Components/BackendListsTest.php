<?php

declare(strict_types=1);

use App\Components\Groups\BackendComponent\BackendLists;

it('renders unordered and ordered lists', function () {
    $unordered = (string) $this->blade('{{ $list }}', ['list' => BackendLists::unordered()]);

    expect($unordered)->toContain('<ul')
        ->toContain('<li')
        ->toContain('list-disc')
        ->toContain('list-inside')
        ->toContain('First item')
        ->toContain('Third item');

    $ordered = (string) $this->blade('{{ $list }}', ['list' => BackendLists::ordered()]);

    expect($ordered)->toContain('<ol')
        ->toContain('list-decimal')
        ->toContain('list-inside')
        ->toContain('Create an account')
        ->toContain('Invite your team');
});

it('renders nested lists inside a parent item', function () {
    $html = (string) $this->blade('{{ $list }}', ['list' => BackendLists::nested()]);

    expect($html)->toContain('Parent item')
        ->toContain('Nested item one')
        ->toContain('Nested item two')
        ->and(substr_count($html, '<ul'))->toBe(2)
        ->and(substr_count($html, 'list-disc'))->toBe(2);
});

it('renders unstyled lists with links', function () {
    $html = (string) $this->blade('{{ $list }}', ['list' => BackendLists::unstyled()]);

    expect($html)->toContain('list-none')
        ->toContain('<a')
        ->toContain('href="#"')
        ->toContain('Dashboard')
        ->toContain('Reports')
        ->toContain('Settings')
        ->toContain('text-cyan-500')
        ->toContain('underline');
});

it('renders divided lists with rows', function () {
    $html = (string) $this->blade('{{ $list }}', ['list' => BackendLists::divided()]);

    expect($html)->toContain('list-none')
        ->toContain('border-b')
        ->toContain('px-4 py-2')
        ->toContain('First row')
        ->toContain('Second row')
        ->toContain('Third row');
});
