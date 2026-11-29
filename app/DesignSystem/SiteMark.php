<?php

declare(strict_types=1);

namespace App\DesignSystem;

use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\Factories\LocalThemeComponentFactory;
use Juaniquillo\BackendComponents\MainBackendComponent;
use Juaniquillo\SvgBackendComponents\Factories\SvgComponentFactory;
use Juaniquillo\SvgBackendComponents\Shapes\SvgShape;
use Juaniquillo\SvgBackendComponents\SvgBackendComponent;
use Juaniquillo\SvgBackendComponents\SvgComponentEnum;
use Juaniquillo\SvgBackendComponents\SvgRenderer;
use RuntimeException;

/**
 * The kitchen sink's own brand: a tap mark, a wordmark lockup and the
 * site paint. Acme keeps its teal; the site speaks amber.
 *
 * The mark is generated once into public/site/ and painted through the
 * site theme group, so it follows the surrounding text colour in every
 * design, light and dark. Regenerate with `php artisan sink:build`
 * after changing the shape.
 */
final class SiteMark
{
    /**
     * @var array<int, string>
     */
    public const FILES = ['kitchen-sink.svg'];

    public static function build(string $directory): void
    {
        SvgRenderer::make(self::shape())->saveTo($directory.'/kitchen-sink.svg');
    }

    /**
     * The mark as a mask-ready glyph: a tap with a drop.
     */
    public static function mark(): MainBackendComponent
    {
        return self::element(ComponentEnum::SPAN)
            ->setAttributes(['aria-hidden' => 'true'])
            ->setThemes(['site' => 'mark']);
    }

    /**
     * The lockup the site chrome shares: mark plus wordmark.
     */
    public static function lockup(string $label = 'Components Kitchen Sink'): MainBackendComponent
    {
        return self::element(ComponentEnum::DIV)
            ->setThemes(['site' => 'lockup'])
            ->setContents([
                self::mark(),
                self::element(ComponentEnum::SPAN)
                    ->setContent($label)
                    ->setThemes(['site' => 'wordmark']),
            ]);
    }

    /**
     * App-themed elements resolve the app's theme folder, where the
     * site group lives, instead of the active design's folder.
     */
    public static function element(ComponentEnum $name): MainBackendComponent
    {
        $component = LocalThemeComponentFactory::make($name);

        if (! $component instanceof MainBackendComponent) {
            throw new RuntimeException('SiteMark builds MainBackendComponent instances.');
        }

        return $component;
    }

    /**
     * The artwork: a riser with a knob, an arm, a nozzle and a drop.
     */
    private static function shape(): SvgBackendComponent
    {
        return SvgComponentFactory::make(SvgComponentEnum::SVG)
            ->setXmlns()
            ->setViewBox(0, 0, 24, 24)
            ->setContents([
                SvgShape::rect(4, 2, 6, 3)->setAttribute('fill', 'black')->setAttribute('rx', '1.5'),
                SvgShape::rect(5, 5, 4, 13)->setAttribute('fill', 'black'),
                SvgShape::rect(3, 18, 8, 3)->setAttribute('fill', 'black')->setAttribute('rx', '1'),
                SvgShape::rect(5, 5, 12, 4)->setAttribute('fill', 'black'),
                SvgShape::rect(14, 5, 4, 8)->setAttribute('fill', 'black'),
                SvgShape::path('M16 15 C16 15 14 18 14 19 A2 2 0 0 0 18 19 C18 18 16 15 16 15 Z')
                    ->setAttribute('fill', 'black'),
            ]);
    }
}
