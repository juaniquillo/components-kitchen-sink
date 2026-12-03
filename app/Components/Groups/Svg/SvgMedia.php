<?php

declare(strict_types=1);

namespace App\Components\Groups\Svg;

use App\Components\Contracts\Component;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;
use Juaniquillo\SvgBackendComponents\Factories\SvgComponentFactory;
use Juaniquillo\SvgBackendComponents\SvgComponentEnum;

class SvgMedia implements Component
{
    use IsGroup;

    const NAME = 'SVG Media';

    public function items(): array
    {
        return [
            'image' => self::image(),
        ];
    }

    public function options(): GroupOptions
    {
        return new GroupOptions;
    }

    public static function image(): BackendComponent
    {
        return SvgComponentFactory::make(SvgComponentEnum::SVG)
            ->setXmlns()
            ->setViewBox(0, 0, 200, 100)
            ->setSize(200, 100)
            ->setContents([
                SvgComponentFactory::make(SvgComponentEnum::IMAGE)
                    ->setAttribute('href', '/images/mail/yellow-lightning-bolt.png')
                    ->setAttribute('preserveAspectRatio', 'xMidYMid meet')
                    ->setAttributes(['x' => '70', 'y' => '10'])
                    ->setSize(60, 80),
            ]);
    }
}
