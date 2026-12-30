<?php

declare(strict_types=1);

namespace App\Components\Groups\Wirekit;

use App\Components\Contracts\Component;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\Factories\ComponentFactory;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

class WirekitButtons implements Component
{
    use IsGroup;

    public const NAME = 'WireKit Buttons';

    public function items(): array
    {
        return [
            self::primary(),
            self::neutral(),
            self::danger(),
            self::outline(),
            self::ghost(),
            self::sizes(),
            self::loading(),
            self::buttonGroup(),
            self::iconSlots(),
            self::accumulatedIconSlot(),
        ];
    }

    public function options(): GroupOptions
    {
        return new GroupOptions;
    }

    public static function primary(): BackendComponent
    {
        return self::button('Save changes')->setAttribute('intent', 'primary');
    }

    public static function neutral(): BackendComponent
    {
        return self::button('Cancel')->setAttribute('intent', 'neutral')->setAttribute('surface', 'soft');
    }

    public static function danger(): BackendComponent
    {
        return self::button('Delete')->setAttribute('intent', 'danger');
    }

    public static function outline(): BackendComponent
    {
        return self::button('Export')->setAttribute('intent', 'neutral')->setAttribute('surface', 'outline');
    }

    public static function ghost(): BackendComponent
    {
        return self::button('Dismiss')->setAttribute('intent', 'neutral')->setAttribute('surface', 'ghost');
    }

    public static function sizes(): BackendComponent
    {
        return ComponentFactory::make(ComponentEnum::COLLECTION)
            ->setContents([
                self::button('Small')->setAttribute('size', 'sm'),
                self::button('Medium')->setAttribute('size', 'md'),
                self::button('Large')->setAttribute('size', 'lg'),
            ]);
    }

    public static function loading(): BackendComponent
    {
        return (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
            ->setContent('Saving…')
            ->setAttribute('intent', 'primary')
            ->setProp('loading', true);
    }

    public static function buttonGroup(): BackendComponent
    {
        return (new WirekitBackendComponent(WirekitComponentEnum::BUTTON_GROUP))
            ->setContents([
                self::button('Day')->setAttribute('intent', 'neutral')->setAttribute('surface', 'soft'),
                self::button('Week')->setAttribute('intent', 'primary'),
                self::button('Month')->setAttribute('intent', 'neutral')->setAttribute('surface', 'soft'),
            ]);
    }

    public static function iconSlots(): BackendComponent
    {
        return (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
            ->setContent('Save changes')
            ->setAttribute('intent', 'primary')
            ->setSlots([
                'iconLeft' => self::icon('check'),
                'iconRight' => self::icon('arrow-right'),
            ]);
    }

    public static function accumulatedIconSlot(): BackendComponent
    {
        return (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
            ->setContent('Publish')
            ->setAttribute('intent', 'success')
            ->addToSlot('iconLeft', self::icon('bolt'))
            ->addToSlot('iconLeft', self::icon('check'));
    }

    private static function button(string $label): WirekitBackendComponent
    {
        return (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))->setContent($label);
    }

    private static function icon(string $name): BackendComponent
    {
        return (new WirekitBackendComponent(WirekitComponentEnum::ICON))
            ->setAttribute('name', $name);
    }
}
