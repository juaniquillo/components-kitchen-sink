<?php

declare(strict_types=1);

use App\Components\Groups\Slate\SlateButtons;

it('renders every button example', function () {
    foreach ((new SlateButtons)->items() as $button) {
        $html = (string) $this->blade('{{ $button }}', ['button' => $button]);

        expect($html)->toContain('data-slot="button"');
    }
});
