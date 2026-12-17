<?php

declare(strict_types=1);

use App\Components\Groups\BackendComponent\BackendTypography;

it('renders every heading level', function () {
    $html = (string) $this->blade('{{ $html }}', ['html' => BackendTypography::headings()]);

    expect($html)->toContain('<h1')->toContain('Heading 1')->toContain('text-4xl')
        ->toContain('<h2')->toContain('Heading 2')->toContain('text-3xl')
        ->toContain('<h3')->toContain('Heading 3')->toContain('text-2xl')
        ->toContain('<h4')->toContain('Heading 4')->toContain('text-xl')
        ->toContain('<h5')->toContain('Heading 5')->toContain('text-lg')
        ->toContain('<h6')->toContain('Heading 6')->toContain('text-sm')
        ->toContain('font-bold')
        ->toContain('font-semibold')
        ->toContain('font-medium')
        ->toContain('text-black')
        ->toContain('dark:text-white');
});

it('renders text sizes and inline marks', function () {
    $text = (string) $this->blade('{{ $html }}', ['html' => BackendTypography::text()]);

    expect($text)->toContain('Small text')->toContain('text-sm')
        ->toContain('Base text')->toContain('text-base')
        ->toContain('Large text')->toContain('text-lg')
        ->toContain('Extra large text')->toContain('text-xl');

    $inline = (string) $this->blade('{{ $html }}', ['html' => BackendTypography::inline()]);

    expect($inline)->toContain('Normal text')
        ->toContain('<b')
        ->toContain('bold text')
        ->toContain('<i')
        ->toContain('italic text')
        ->toContain('<em')
        ->toContain('emphasized text')
        ->toContain('<strong')
        ->toContain('strong text')
        ->toContain('<small')
        ->toContain('small text');
});

it('renders text alignment and transformation variations', function () {
    $html = (string) $this->blade('{{ $html }}', ['html' => BackendTypography::variations()]);

    expect($html)->toContain('text-left')
        ->toContain('text-center')
        ->toContain('text-right')
        ->toContain('uppercase')
        ->toContain('underline')
        ->toContain('Left aligned')
        ->toContain('Center aligned')
        ->toContain('Right aligned');
});

it('renders internal, secondary and external links', function () {
    $html = (string) $this->blade('{{ $html }}', ['html' => BackendTypography::links()]);

    expect($html)->toContain('Internal link')
        ->toContain('text-cyan-500')
        ->toContain('dark:text-cyan-300')
        ->toContain('Secondary link')
        ->toContain('text-slate-500')
        ->toContain('External link')
        ->toContain('href="https://example.com"')
        ->toContain('target="_blank"')
        ->toContain('rel="noopener noreferrer"')
        ->toContain('underline');
});
