<?php

declare(strict_types=1);

use Juaniquillo\BackendDesignSystem\Components\Stat;
use Juaniquillo\BackendDesignSystem\Designs\Design;
use Juaniquillo\BackendDesignSystem\Theme\Size;
use Juaniquillo\BackendDesignSystem\Theme\Trend;

it('renders headline figures with list semantics in every design', function () {
    foreach (['base', 'base-dual', 'classic', 'soft', 'grove', 'signal', 'pop'] as $key) {
        config(['backend-design-system.default' => $key]);
        app()->forgetInstance(Design::class);

        $design = app(Design::class);

        $html = (string) Stat::make($design)
            ->label('Total revenue')
            ->value('$48,290')
            ->delta('+12.4%', Trend::Up)
            ->size(Size::Lg)
            ->toHtml();

        expect($html)
            ->toContain('<dl')
            ->toContain('<dt')
            ->toContain('<dd')
            ->toContain('Total revenue')
            ->toContain('$48,290')
            ->toContain('+12.4%')
            ->toContain('sr-only');
    }
});
