<?php

declare(strict_types=1);

use App\Components\Groups\Bootstrap\BootstrapBadge;

it('renders every badge variant as a bootstrap span', function () {
    $variants = [
        'primary' => ['Primary', 'badge bg-primary text-white'],
        'secondary' => ['Secondary', 'badge bg-secondary text-white'],
        'success' => ['Success', 'badge bg-success text-white'],
        'danger' => ['Danger', 'badge bg-danger text-white'],
        'warning' => ['Warning', 'badge bg-warning text-dark'],
        'info' => ['Info', 'badge bg-info text-white'],
        'light' => ['Light', 'badge bg-light text-dark'],
        'dark' => ['Dark', 'badge bg-dark text-white'],
        'link' => ['Link', 'badge text-reset'],
    ];

    foreach ($variants as $variant => [$label, $class]) {
        $html = (string) $this->blade('{{ $badge }}', ['badge' => BootstrapBadge::{$variant}()]);

        expect($html)->toContain('<span')
            ->toContain($class)
            ->toContain($label);
    }

    expect((string) $this->blade('{{ $badge }}', ['badge' => BootstrapBadge::link()]))
        ->not->toContain('bg-');

    foreach ((new BootstrapBadge)->items() as $badge) {
        expect((string) $this->blade('{{ $badge }}', ['badge' => $badge]))->toContain('<span');
    }
});
