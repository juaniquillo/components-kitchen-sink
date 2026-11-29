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
 * The Acme Studio brand: a monochrome mark, a wordmark lockup and the
 * outbound website address.
 *
 * The mark is generated once into public/brand/ and painted through the
 * brand theme group, so it follows the surrounding text colour in every
 * design, light and dark. Regenerate with `php artisan brand:build`
 * after changing the shape.
 */
final class Brand
{
    public const WEBSITE = 'https://example.com';

    /**
     * @var array<int, string>
     */
    public const FILES = ['acme-mark.svg'];

    public static function build(string $directory): void
    {
        SvgRenderer::make(self::shape())->saveTo($directory.'/acme-mark.svg');
    }

    /**
     * The mark as a mask-ready glyph: three ascending rounded bars.
     */
    public static function mark(): MainBackendComponent
    {
        return self::brand(ComponentEnum::SPAN)
            ->setAttributes(['aria-hidden' => 'true'])
            ->setThemes(['brand' => 'mark']);
    }

    /**
     * The lockup the examples share: mark plus wordmark.
     */
    public static function lockup(?string $label = 'Acme Studio'): MainBackendComponent
    {
        $word = self::brand(ComponentEnum::SPAN);

        return self::brand(ComponentEnum::DIV)
            ->setThemes(['brand' => 'lockup'])
            ->setContents([
                self::mark(),
                $word
                    ->setContent($label)
                    ->setThemes(['brand' => 'wordmark']),
            ]);
    }

    /**
     * App-themed elements resolve the app's theme folder, where the
     * brand group lives, instead of the active design's folder.
     */
    public static function element(ComponentEnum $name): MainBackendComponent
    {
        return self::brand($name);
    }

    private static function brand(ComponentEnum $name): MainBackendComponent
    {
        $component = LocalThemeComponentFactory::make($name);

        if (! $component instanceof MainBackendComponent) {
            throw new RuntimeException('Brand builds MainBackendComponent instances.');
        }

        return $component;
    }

    /**
     * The artwork: three bars rising left to right, a nod to the
     * revenue charts in the examples.
     */
    private static function shape(): SvgBackendComponent
    {
        return SvgComponentFactory::make(SvgComponentEnum::SVG)
            ->setXmlns()
            ->setViewBox(0, 0, 24, 24)
            ->setContents([
                SvgShape::rect(2, 13, 6, 8)->setAttribute('fill', 'black')->setAttribute('rx', '1.5'),
                SvgShape::rect(9, 9, 6, 12)->setAttribute('fill', 'black')->setAttribute('rx', '1.5'),
                SvgShape::rect(16, 5, 6, 16)->setAttribute('fill', 'black')->setAttribute('rx', '1.5'),
            ]);
    }
}
