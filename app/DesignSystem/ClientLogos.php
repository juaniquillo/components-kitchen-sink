<?php

declare(strict_types=1);

namespace App\DesignSystem;

use Juaniquillo\SvgBackendComponents\Factories\SvgComponentFactory;
use Juaniquillo\SvgBackendComponents\Shapes\SvgPath;
use Juaniquillo\SvgBackendComponents\Shapes\SvgShape;
use Juaniquillo\SvgBackendComponents\SvgBackendComponent;
use Juaniquillo\SvgBackendComponents\SvgComponentEnum;
use Juaniquillo\SvgBackendComponents\SvgRenderer;

/**
 * The customer wordmark glyphs for the landing proof band.
 *
 * Simple 24x24 monochrome masks, generated once into public/logos/ and
 * painted through the type theme group, like the nav icons. Regenerate
 * with `php artisan logos:build` after changing a shape.
 */
final class ClientLogos
{
    /**
     * @var array<int, string>
     */
    public const FILES = ['meridian.svg', 'foundry.svg', 'northloop.svg', 'copperline.svg'];

    public static function build(string $directory): void
    {
        $logos = [
            'meridian' => self::meridian(),
            'foundry' => self::foundry(),
            'northloop' => self::northloop(),
            'copperline' => self::copperline(),
        ];

        foreach ($logos as $name => $logo) {
            SvgRenderer::make($logo)->saveTo($directory.'/'.$name.'.svg');
        }
    }

    /**
     * A ring with a horizontal diameter and a solid lower half.
     */
    public static function meridian(): SvgBackendComponent
    {
        return SvgComponentFactory::make(SvgComponentEnum::SVG)
            ->setXmlns()
            ->setViewBox(0, 0, 24, 24)
            ->setContents([
                SvgShape::path(
                    SvgPath::start('6', '12')->arcTo(6, 6, 0, false, false, '18', '12')->close()
                )->setAttribute('fill', 'black'),
                SvgShape::circle(12, 12, 8)
                    ->setAttribute('fill', 'none')
                    ->setAttribute('stroke', 'black')
                    ->setAttribute('stroke-width', '2'),
                SvgShape::line(4, 12, 20, 12)
                    ->setAttribute('stroke', 'black')
                    ->setAttribute('stroke-width', '2')
                    ->setAttribute('stroke-linecap', 'round'),
            ]);
    }

    /**
     * A hexagon outline: an ingot seen head-on.
     */
    public static function foundry(): SvgBackendComponent
    {
        return SvgComponentFactory::make(SvgComponentEnum::SVG)
            ->setXmlns()
            ->setViewBox(0, 0, 24, 24)
            ->setContent(
                SvgShape::polygon('12,3 20,7.5 20,16.5 12,21 4,16.5 4,7.5')
                    ->setAttributes([
                        'fill' => 'none',
                        'stroke' => 'black',
                        'stroke-width' => '2',
                        'stroke-linejoin' => 'round',
                    ])
            );
    }

    /**
     * A ring with a wedge cut: a loop that reads as a compass.
     */
    public static function northloop(): SvgBackendComponent
    {
        return SvgComponentFactory::make(SvgComponentEnum::SVG)
            ->setXmlns()
            ->setViewBox(0, 0, 24, 24)
            ->setContent(
                SvgShape::path(
                    SvgPath::start('14.74', '4.48')->arcTo(8, 8, 0, true, true, '9.26', '4.48')
                )->setAttributes([
                    'fill' => 'none',
                    'stroke' => 'black',
                    'stroke-width' => '2',
                    'stroke-linecap' => 'round',
                ])
            );
    }

    /**
     * A solid triangle: a delta, the heavy mark in the row.
     */
    public static function copperline(): SvgBackendComponent
    {
        return SvgComponentFactory::make(SvgComponentEnum::SVG)
            ->setXmlns()
            ->setViewBox(0, 0, 24, 24)
            ->setContent(
                SvgShape::polygon('12,4 21,20 3,20')
                    ->setAttributes([
                        'fill' => 'black',
                        'stroke' => 'black',
                        'stroke-width' => '2',
                        'stroke-linejoin' => 'round',
                    ])
            );
    }
}
