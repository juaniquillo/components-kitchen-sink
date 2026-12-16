<?php

declare(strict_types=1);

use App\Components\Groups\Flux\FluxUITables;

it('disables the flex row and hides overflow', function () {
    $options = (new FluxUITables)->options();

    expect($options->container->disableFlex)->toBeTrue()
        ->and($options->box->getCSS())->toContain('overflow-hidden');
});

it('renders every table example', function () {
    foreach ((new FluxUITables)->items() as $table) {
        $html = (string) $this->blade('{{ $table }}', ['table' => $table]);

        expect($html)->toContain('data-flux-table');
    }
});
