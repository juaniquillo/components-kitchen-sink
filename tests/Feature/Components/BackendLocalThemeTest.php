<?php

declare(strict_types=1);

use App\Components\Groups\BackendComponent\BackendLocalTheme;

it('renders a card from the local card and type themes', function () {
    $html = (string) $this->blade('{{ $card }}', ['card' => BackendLocalTheme::card()]);

    expect($html)->toContain('rounded-lg border border-zinc-200 bg-white shadow-sm')
        ->toContain('shadow-lg')
        ->toContain('border-b')
        ->toContain('border-t')
        ->toContain('Local card')
        ->toContain('font-[family-name:var(--font-display)]')
        ->toContain('text-lg opacity-80')
        ->toContain('text-sm opacity-70');
});

it('renders a form from the local inputs theme', function () {
    $html = (string) $this->blade('{{ $form }}', ['form' => BackendLocalTheme::form()]);

    expect($html)->toContain('<form')
        ->toContain('name="local-email"')
        ->toContain('bg-sky-200')
        ->toContain('dark:bg-sky-950')
        ->toContain('border border-gray-300 border-2 rounded-md px-3 py-2 mt-1')
        ->toContain('bg-gray-200')
        ->toContain('dark:bg-gray-900')
        ->toContain('focus-visible:border-blue-500')
        ->toContain('checked:bg-blue-500')
        ->toContain('name="local-name"')
        ->toContain('name="local-bio"')
        ->toContain('name="local-updates"')
        ->toContain('name="local-plan"')
        ->toContain('for="local-updates"')
        ->toContain('for="local-plan-free"');
});

it('renders the local type voices', function () {
    $html = (string) $this->blade('{{ $voices }}', ['voices' => BackendLocalTheme::type()]);

    expect($html)->toContain('Eyebrow voice')
        ->toContain('text-sm font-semibold uppercase tracking-widest opacity-70')
        ->toContain('Lead paragraph voice')
        ->toContain('text-lg opacity-80')
        ->toContain('Note voice')
        ->toContain('Struck price')
        ->toContain('line-through')
        ->toContain('$24/mo')
        ->toContain('text-3xl font-bold tracking-tight')
        ->toContain('$48,290')
        ->toContain('Acme Studio')
        ->toContain('text-lg');
});

it('renders local layout primitives with the fixed spacing keys', function () {
    $html = (string) $this->blade('{{ $row }}', ['row' => BackendLocalTheme::layout()]);

    expect($html)->toContain('flex')
        ->toContain('flex-row')
        ->toContain('flex-wrap')
        ->toContain('gap-1')
        ->toContain('px-3 py-1')
        ->toContain('my-1')
        ->toContain('text-black')
        ->toContain('dark:text-white')
        ->toContain('Wraps')
        ->toContain('on narrow')
        ->toContain('screens');
});
