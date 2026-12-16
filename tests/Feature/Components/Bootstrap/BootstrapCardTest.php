<?php

declare(strict_types=1);

use App\Components\Groups\Bootstrap\BootstrapCard;

it('renders cards with and without an image', function () {
    $simple = (string) $this->blade('{{ $card }}', ['card' => BootstrapCard::simple()]);
    $noImage = (string) $this->blade('{{ $card }}', ['card' => BootstrapCard::noImage()]);

    expect($simple)->toContain('card')
        ->toContain('card-img-top')
        ->toContain('https://placehold.co/400x200')
        ->toContain('card-body')
        ->toContain('card-title')
        ->toContain('Simple card')
        ->toContain('card-text')
        ->toContain('This is simple content')
        ->and($noImage)->toContain('card')
        ->toContain('card-body')
        ->toContain('card-title')
        ->toContain('Simple card without image')
        ->toContain('card-subtitle')
        ->toContain('Subtitle included')
        ->toContain('card-text')
        ->not->toContain('card-img-top');
});
