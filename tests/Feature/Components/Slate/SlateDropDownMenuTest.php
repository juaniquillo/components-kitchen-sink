<?php

declare(strict_types=1);

use App\Components\Groups\Slate\SlateDropDownMenu;

it('renders every dropdown menu example', function () {
    foreach ((new SlateDropDownMenu)->items() as $menu) {
        $html = (string) $this->blade('{{ $menu }}', ['menu' => $menu]);

        expect($html)->toContain('data-slot="dropdown-menu"')
            ->toContain('role="menu"');
    }
});
