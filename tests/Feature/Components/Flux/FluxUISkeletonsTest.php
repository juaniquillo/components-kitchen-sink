<?php

declare(strict_types=1);

use App\Components\Groups\Flux\FluxUISkeletons;

it('disables the flex row', function () {
    expect((new FluxUISkeletons)->options()->container->disableFlex)->toBeTrue();
});

it('renders every skeleton example', function () {
    foreach ((new FluxUISkeletons)->items() as $skeleton) {
        $html = (string) $this->blade('{{ $skeleton }}', ['skeleton' => $skeleton]);

        expect($html)->toContain('data-flux-skeleton');
    }
});
