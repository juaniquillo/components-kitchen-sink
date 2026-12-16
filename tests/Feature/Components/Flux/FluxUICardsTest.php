<?php

declare(strict_types=1);

use App\Components\Groups\Flux\FluxUICards;

it('stacks its cards in a column', function () {
    expect((new FluxUICards)->options()->container->flexColumn)->toBeTrue();
});

it('renders an interactive card with its click handler', function () {
    $html = (string) $this->blade('{{ $card }}', ['card' => FluxUICards::interactive()]);

    expect($html)->toContain('data-flux-card')
        ->toContain('cursor-pointer')
        ->toContain('x-on:click')
        ->toContain('Interactive card');
});

it('renders every card example', function () {
    foreach ((new FluxUICards)->items() as $card) {
        $html = (string) $this->blade('{{ $card }}', ['card' => $card]);

        expect($html)->toContain('data-flux-card');
    }
});
