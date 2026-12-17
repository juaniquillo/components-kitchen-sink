<?php

declare(strict_types=1);

use App\Components\Groups\BackendComponent\BackendCards;

it('renders a card with header, body and footer', function () {
    $html = (string) $this->blade('{{ $card }}', ['card' => BackendCards::simple()]);

    expect($html)->toContain('rounded-lg border border-zinc-200 bg-white shadow-sm')
        ->toContain('border-b')
        ->toContain('border-t')
        ->toContain('px-6 py-4')
        ->toContain('<h2')
        ->toContain('Card title')
        ->toContain('A simple card body composed from backend components.')
        ->toContain('Updated just now');
});

it('renders H3 cards with a subtitle', function () {
    $html = (string) $this->blade('{{ $card }}', ['card' => BackendCards::titled()]);

    expect($html)->toContain('<h3')
        ->toContain('Card with subtitle')
        ->toContain('Supporting context below the title')
        ->toContain('text-slate-500')
        ->toContain('dark:text-slate-400');
});

it('renders footer actions inside a card', function () {
    $html = (string) $this->blade('{{ $card }}', ['card' => BackendCards::actions()]);

    expect($html)->toContain('Invite teammate')
        ->toContain('Send an invitation to join this workspace.')
        ->toContain('Cancel')
        ->toContain('Send invite')
        ->toContain('bg-gray-700')
        ->toContain('bg-blue-700')
        ->toContain('type="button"');
});

it('renders elevated and compact card variants', function () {
    $elevated = (string) $this->blade('{{ $card }}', ['card' => BackendCards::elevated()]);
    $compact = (string) $this->blade('{{ $card }}', ['card' => BackendCards::compact()]);

    expect($elevated)->toContain('shadow-lg')
        ->toContain('Elevated card')
        ->toContain('Elevated variant');

    expect($compact)->toContain('px-4 py-3')
        ->toContain('px-4 py-2')
        ->toContain('<h3')
        ->toContain('Compact card')
        ->toContain('Compact variant');
});
