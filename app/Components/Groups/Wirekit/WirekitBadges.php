<?php

declare(strict_types=1);

namespace App\Components\Groups\Wirekit;

use App\Components\Contracts\Component;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

class WirekitBadges implements Component
{
    use IsGroup;

    public const NAME = 'WireKit Badges';

    public function items(): array
    {
        return [
            self::neutral(),
            self::primary(),
            self::success(),
            self::warning(),
            self::danger(),
            self::info(),
            self::solid(),
            self::outline(),
            self::withDot(),
            self::withIcon(),
        ];
    }

    public function options(): GroupOptions
    {
        return new GroupOptions;
    }

    public static function neutral(): BackendComponent
    {
        return self::badge('Draft')->setAttribute('intent', 'neutral');
    }

    public static function primary(): BackendComponent
    {
        return self::badge('New')->setAttribute('intent', 'primary');
    }

    public static function success(): BackendComponent
    {
        return self::badge('Paid')->setAttribute('intent', 'success');
    }

    public static function warning(): BackendComponent
    {
        return self::badge('Pending')->setAttribute('intent', 'warning');
    }

    public static function danger(): BackendComponent
    {
        return self::badge('Failed')->setAttribute('intent', 'danger');
    }

    public static function info(): BackendComponent
    {
        return self::badge('Processing')->setAttribute('intent', 'info');
    }

    public static function solid(): BackendComponent
    {
        return self::badge('Live')
            ->setAttribute('intent', 'success')
            ->setAttribute('surface', 'solid');
    }

    public static function outline(): BackendComponent
    {
        return self::badge('Beta')
            ->setAttribute('intent', 'primary')
            ->setAttribute('surface', 'outline');
    }

    public static function withDot(): BackendComponent
    {
        return self::badge('Online')
            ->setAttribute('intent', 'success')
            ->setProp('dot', true);
    }

    public static function withIcon(): BackendComponent
    {
        return self::badge('Verified')
            ->setAttribute('intent', 'success')
            ->setAttribute('leadingIcon', 'check');
    }

    private static function badge(string $label): WirekitBackendComponent
    {
        return (new WirekitBackendComponent(WirekitComponentEnum::BADGE))->setContent($label);
    }
}
