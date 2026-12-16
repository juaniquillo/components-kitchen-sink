<?php

declare(strict_types=1);

use App\Components\Groups\Flux\FluxUIBadges;

it('renders every badge example', function () {
    foreach ((new FluxUIBadges)->items() as $badge) {
        $html = (string) $this->blade('{{ $badge }}', ['badge' => $badge]);

        expect($html)->toContain('data-flux-badge');
    }
});
