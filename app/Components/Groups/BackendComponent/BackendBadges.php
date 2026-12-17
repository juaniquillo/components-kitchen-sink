<?php

declare(strict_types=1);

namespace App\Components\Groups\BackendComponent;

use App\Components\Contracts\Component;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\Factories\ComponentFactory;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

class BackendBadges implements Component
{
    use IsGroup;

    public const NAME = 'Backend Badges';

    public function options(): GroupOptions
    {
        return new GroupOptions;
    }

    /** @return array<array-key, mixed> */
    public function items(): array
    {
        return [
            self::default(),
            self::secondary(),
            self::error(),
            self::success(),
            self::warning(),
            self::info(),
            self::secondaryLight(),
            self::outline(),
            self::status(),
            self::variations(),
        ];
    }

    public static function default(): BackendComponent
    {
        return self::badge('Default', 'default', 'light');
    }

    public static function secondary(): BackendComponent
    {
        return self::badge('Secondary', 'secondary', 'light');
    }

    public static function error(): BackendComponent
    {
        return self::badge('Error', 'error', 'light');
    }

    public static function success(): BackendComponent
    {
        return self::badge('Success', ['success', 'success-dark'], ['success', 'success-dark']);
    }

    public static function warning(): BackendComponent
    {
        return self::badge('Warning', 'warning', 'default');
    }

    public static function info(): BackendComponent
    {
        return self::badge('Info', 'info', 'light');
    }

    public static function secondaryLight(): BackendComponent
    {
        return self::badge('Secondary Light', 'secondary-light', 'light');
    }

    public static function outline(): BackendComponent
    {
        return self::row(
            self::outlineBadge('Default', ['default', 'default-dark']),
            self::outlineBadge('Secondary', ['secondary', 'secondary-dark']),
            self::outlineBadge('Error', ['error', 'error-dark']),
            self::outlineBadge('Success', ['success', 'success-dark']),
            self::outlineBadge('Warning', ['warning', 'warning-dark']),
            self::outlineBadge('Info', ['info', 'info-dark']),
        );
    }

    public static function status(): BackendComponent
    {
        return self::row(
            self::statusBadge('Online', 'success'),
            self::statusBadge('Away', 'warning'),
            self::statusBadge('Offline', 'error'),
        );
    }

    public static function variations(): BackendComponent
    {
        return self::row(
            self::badge('Pill', 'default', 'light'),
            self::badge('Rounded', 'default', 'light', 'chip', 'md'),
            self::badge('Bordered', 'default', 'light', 'chip', 'sm', ['border' => ['solid', 'sm', 'default', 'default-dark']]),
        );
    }

    /**
     * @param  string|array<int|string, string>  $background
     * @param  string|array<int|string, string>  $color
     * @param  string|array<int|string, string>  $radius
     * @param  array<string, string|array<int|string, string>>  $themes
     */
    private static function badge(
        string $label,
        string|array $background,
        string|array $color,
        string $padding = 'chip',
        string|array $radius = 'full',
        array $themes = [],
    ): BackendComponent {
        return ComponentFactory::make(ComponentEnum::SPAN)
            ->setContent($label)
            ->setThemes([
                'display' => 'inline-flex',
                'background' => $background,
                'color' => $color,
                'padding' => $padding,
                'border-radius' => $radius,
                'font' => 'medium',
                'text' => 'xs',
                ...$themes,
            ]);
    }

    /**
     * @param  string|array<int|string, string>  $color
     */
    private static function outlineBadge(string $label, string|array $color): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::SPAN)
            ->setContent($label)
            ->setThemes([
                'display' => 'inline-flex',
                'border' => ['solid', 'sm'],
                'color' => $color,
                'padding' => 'chip',
                'border-radius' => 'full',
                'font' => 'medium',
                'text' => 'xs',
            ]);
    }

    private static function statusBadge(string $label, string $dotBackground): BackendComponent
    {
        $dot = ComponentFactory::make(ComponentEnum::SPAN)
            ->setThemes([
                'size' => 'sm',
                'border-radius' => 'full',
                'background' => $dotBackground,
            ]);

        $text = ComponentFactory::make(ComponentEnum::SPAN)
            ->setContent($label);

        return ComponentFactory::make(ComponentEnum::SPAN)
            ->setContents([$dot, $text])
            ->setThemes([
                'display' => 'inline-flex',
                'flex' => ['items-center', 'gap-sm'],
                'border' => ['solid', 'sm', 'default', 'default-dark'],
                'color' => ['default', 'default-dark'],
                'padding' => 'chip',
                'border-radius' => 'full',
                'font' => 'medium',
                'text' => 'xs',
            ]);
    }

    private static function row(BackendComponent ...$badges): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::COLLECTION)
            ->setContents($badges);
    }
}
