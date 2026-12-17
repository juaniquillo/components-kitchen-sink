<?php

declare(strict_types=1);

namespace App\Components\Groups\BackendComponent;

use App\Components\Contracts\Component;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\Factories\ComponentFactory;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

class BackendAlerts implements Component
{
    use IsGroup;

    public const NAME = 'Backend Alerts';

    public function options(): GroupOptions
    {
        return new GroupOptions;
    }

    /** @return array<array-key, mixed> */
    public function items(): array
    {
        return [
            self::info(),
            self::success(),
            self::warning(),
            self::error(),
            self::withTitle(),
            self::lighter(),
        ];
    }

    public static function info(): BackendComponent
    {
        return self::alert('A new update is available.', 'info', 'light');
    }

    public static function success(): BackendComponent
    {
        return self::alert('Your changes have been saved.', ['success', 'success-dark'], ['success', 'success-dark']);
    }

    public static function warning(): BackendComponent
    {
        return self::alert('Please review the highlighted fields.', 'warning', 'default');
    }

    public static function error(): BackendComponent
    {
        return self::alert('Something went wrong. Try again.', 'error', 'light');
    }

    public static function withTitle(): BackendComponent
    {
        return self::row(
            self::titledAlert('Heads up', 'Your trial ends in three days.', 'info', 'light'),
            self::titledAlert('Saved', 'Your changes are live.', ['success', 'success-dark'], ['success', 'success-dark']),
            self::titledAlert('Careful', 'This action cannot be undone.', 'warning', 'default'),
            self::titledAlert('Failed', 'The payment could not be processed.', 'error', 'light'),
        );
    }

    public static function lighter(): BackendComponent
    {
        return self::row(
            self::lighterAlert('Everything is up to date.', 'success-lighter'),
            self::lighterAlert('Check the warning details.', 'warning-lighter'),
            self::lighterAlert('No new notifications.', 'secondary-lighter'),
        );
    }

    /**
     * @param  string|array<int|string, string>  $background
     * @param  string|array<int|string, string>  $color
     */
    private static function alert(string $message, string|array $background, string|array $color): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::DIV)
            ->setContent($message)
            ->setThemes([
                'background' => $background,
                'color' => $color,
                'border' => ['solid', 'sm'],
                'border-radius' => 'md',
                'padding' => 'sm',
            ]);
    }

    /**
     * @param  string|array<int|string, string>  $background
     * @param  string|array<int|string, string>  $color
     */
    private static function titledAlert(string $title, string $body, string|array $background, string|array $color): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::DIV)
            ->setContents([
                ComponentFactory::make(ComponentEnum::STRONG)
                    ->setContent($title)
                    ->setThemes([
                        'font' => 'semibold',
                    ]),
                ComponentFactory::make(ComponentEnum::PARAGRAPH)
                    ->setContent($body)
                    ->setThemes([
                        'text' => 'sm',
                    ]),
            ])
            ->setThemes([
                'background' => $background,
                'color' => $color,
                'border' => ['solid', 'sm'],
                'border-radius' => 'md',
                'padding' => 'sm',
            ]);
    }

    private static function lighterAlert(string $message, string $variant): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::DIV)
            ->setContent($message)
            ->setThemes([
                'action' => $variant,
                'color' => 'default',
                'border' => ['solid', 'sm'],
                'border-radius' => 'md',
                'padding' => 'sm',
            ]);
    }

    private static function row(BackendComponent ...$alerts): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::COLLECTION)
            ->setContents($alerts);
    }
}
