<?php

declare(strict_types=1);

use App\Components\Groups\Bootstrap\BootstrapCarousel;

it('renders every carousel variant with its own id', function () {
    $default = (string) $this->blade('{{ $carousel }}', ['carousel' => BootstrapCarousel::default()]);
    $indicators = (string) $this->blade('{{ $carousel }}', ['carousel' => BootstrapCarousel::withIndicators()]);
    $controls = (string) $this->blade('{{ $carousel }}', ['carousel' => BootstrapCarousel::withControls()]);

    expect($default)->toContain('id="carousel-default"')
        ->toContain('carousel')
        ->toContain('carousel-inner')
        ->toContain('carousel-item')
        ->toContain('active')
        ->toContain('img-fluid')
        ->toContain('https://placehold.co/400x200')
        ->and($indicators)->toContain('id="carousel-indicators"')
        ->toContain('carousel-indicators')
        ->toContain('data-bs-slide-to')
        ->toContain('aria-current')
        ->and($controls)->toContain('id="carousel-controls"')
        ->toContain('carousel-control-prev')
        ->toContain('carousel-control-next')
        ->toContain('data-bs-slide="prev"')
        ->toContain('data-bs-slide="next"')
        ->toContain('visually-hidden');
});
