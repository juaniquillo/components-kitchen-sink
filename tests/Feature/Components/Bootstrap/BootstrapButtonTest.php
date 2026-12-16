<?php

declare(strict_types=1);

use App\Components\Groups\Bootstrap\BootstrapButton;

it('renders every button variant with its bootstrap class', function () {
    $variants = [
        'primary' => ['Primary', 'btn btn-primary'],
        'secondary' => ['Secondary', 'btn btn-secondary'],
        'success' => ['Success', 'btn btn-success'],
        'danger' => ['Danger', 'btn btn-danger'],
        'link' => ['Link', 'btn btn-link'],
    ];

    foreach ($variants as $variant => [$label, $class]) {
        $html = (string) $this->blade('{{ $button }}', ['button' => BootstrapButton::{$variant}()]);

        expect($html)->toContain('<button')
            ->toContain('type="button"')
            ->toContain($class)
            ->toContain($label);
    }

    foreach ((new BootstrapButton)->items() as $button) {
        expect((string) $this->blade('{{ $button }}', ['button' => $button]))->toContain('<button');
    }
});
