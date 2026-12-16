<?php

declare(strict_types=1);

use App\Components\Groups\Slate\SlateCarousel;

it('renders every carousel example', function () {
    foreach ((new SlateCarousel)->items() as $carousel) {
        $html = (string) $this->blade('{{ $carousel }}', ['carousel' => $carousel]);

        expect($html)->toContain('data-slot="carousel"');
    }
});
