<?php

declare(strict_types=1);

use App\Components\Groups\Slate\SlateDialog;

it('renders every dialog example', function () {
    foreach ((new SlateDialog)->items() as $dialog) {
        $html = (string) $this->blade('{{ $dialog }}', ['dialog' => $dialog]);

        expect($html)->toContain('data-slot="dialog"')
            ->toContain('data-slot="dialog-trigger"');
    }
});
