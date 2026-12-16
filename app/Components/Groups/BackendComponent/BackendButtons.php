<?php

declare(strict_types=1);

namespace App\Components\Groups\BackendComponent;

use App\Components\Contracts\Component;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\Factories\ComponentFactory;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

class BackendButtons implements Component
{
    use IsGroup;

    public const NAME = 'Backend Buttons';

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
            self::info(),
            self::warning(),
            self::secondaryLight(),
            self::lighter(),
            self::links(),
            self::variations(),
        ];
    }

    public static function default(): BackendComponent
    {
        return self::row(
            self::button('Default Button', 'default', 'button', 'light'),
            self::button('Compact Button', 'default', 'button-compact', 'light'),
            self::button('Rounded Button', 'default', 'button-compact', 'light', ['border-radius' => 'md']),
        );
    }

    public static function secondary(): BackendComponent
    {
        return self::button('Secondary Button', 'secondary', 'button', 'light');
    }

    public static function error(): BackendComponent
    {
        return self::button('Error Button', 'error', 'button', 'light');
    }

    public static function success(): BackendComponent
    {
        return self::button('Success Button', 'success', 'button', 'light');
    }

    public static function info(): BackendComponent
    {
        return self::button('Info Button', 'info', 'button', 'light');
    }

    public static function warning(): BackendComponent
    {
        return self::button('Warning Button', 'warning', 'button', 'default');
    }

    public static function secondaryLight(): BackendComponent
    {
        return self::button('Secondary Light Button', 'secondary-light', 'button', 'light');
    }

    public static function lighter(): BackendComponent
    {
        return self::row(
            self::button('Success Lighter Button', 'success-lighter', 'button', 'default'),
            self::button('Warning Lighter Button', 'warning-lighter', 'button', 'default'),
            self::button('Secondary Lighter Button', 'secondary-lighter', 'button', 'default'),
        );
    }

    public static function links(): BackendComponent
    {
        return self::row(
            self::button('Link Button', 'link', 'link', null),
            self::button('Error Link Button', 'link-error', 'link', null),
            self::button('Success Link Button', 'link-success', 'link', null),
            self::button('Secondary Link Button', 'link-secondary', 'link', null),
            self::button('Info Link Button', 'link-info', 'link', null),
            self::button('Warning Link Button', 'link-warning', 'link', null),
        );
    }

    public static function variations(): BackendComponent
    {
        return self::row(
            self::button('Medium Button', 'default', 'button-medium', 'light'),
            self::button('Big Button', 'default', 'button-big', 'light'),
            self::button('Pill Button', 'default', 'button-compact', 'light', ['border-radius' => 'full']),
            self::button('Disabled Button', 'default', 'button', 'light', [], ['disabled' => 'disabled']),
        );
    }

    /**
     * @param  array<string, string>  $themes
     * @param  array<string, string>  $attributes
     */
    private static function button(
        string $label,
        string $action,
        string $padding = 'button',
        ?string $color = 'light',
        array $themes = [],
        array $attributes = [],
    ): BackendComponent {
        $buttonThemes = [
            'action' => $action,
            'padding' => $padding,
        ];

        if ($color !== null) {
            $buttonThemes['color'] = $color;
        }

        return ComponentFactory::make(ComponentEnum::BUTTON)
            ->setContent($label)
            ->setAttribute('type', 'button')
            ->setThemes([...$buttonThemes, ...$themes])
            ->setAttributes($attributes);
    }

    private static function row(BackendComponent ...$buttons): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::COLLECTION)
            ->setContents($buttons);
    }
}
