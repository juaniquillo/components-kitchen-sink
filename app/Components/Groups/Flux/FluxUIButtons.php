<?php

declare(strict_types=1);

namespace App\Components\Groups\Flux;

use App\Components\Contracts\Component;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\FluxBackendComponents\Factories\FluxComponentFactory;
use Juaniquillo\FluxBackendComponents\FluxComponentEnum;

class FluxUIButtons implements Component
{
    use IsGroup;

    const NAME = 'Flux UI Buttons';

    public function items(): array
    {
        return [
            self::primary(),
            self::danger(),
            self::ghost(),
            self::outline(),
            self::sizes(),
            self::withIcon(),
        ];
    }

    public function options(): GroupOptions
    {
        return new GroupOptions;
    }

    public static function primary(): mixed
    {
        return FluxComponentFactory::make(FluxComponentEnum::BUTTON)
            ->setAttribute('variant', 'primary')
            ->setContent('Primary');
    }

    public static function danger(): mixed
    {
        return FluxComponentFactory::make(FluxComponentEnum::BUTTON)
            ->setAttribute('variant', 'danger')
            ->setContent('Danger');
    }

    public static function ghost(): mixed
    {
        return FluxComponentFactory::make(FluxComponentEnum::BUTTON)
            ->setAttribute('variant', 'ghost')
            ->setContent('Ghost');
    }

    public static function outline(): mixed
    {
        return FluxComponentFactory::make(FluxComponentEnum::BUTTON)
            ->setAttribute('variant', 'outline')
            ->setContent('Outline');
    }

    public static function sizes(): mixed
    {
        return FluxComponentFactory::make(FluxComponentEnum::BUTTON)
            ->setAttribute('variant', 'primary')
            ->setAttribute('size', 'sm')
            ->setContent('Small');
    }

    public static function withIcon(): mixed
    {
        return FluxComponentFactory::make(FluxComponentEnum::BUTTON)
            ->setAttribute('variant', 'primary')
            ->setAttribute('icon', 'plus')
            ->setContent('Add item');
    }
}
