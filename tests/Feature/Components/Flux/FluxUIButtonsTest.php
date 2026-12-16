<?php

declare(strict_types=1);

use App\Components\Groups\Flux\FluxUIButtons;

it('renders every button example', function () {
    foreach ((new FluxUIButtons)->items() as $button) {
        $html = (string) $this->blade('{{ $button }}', ['button' => $button]);

        expect($html)->toContain('data-flux-button');
    }
});
