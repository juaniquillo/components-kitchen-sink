<?php

declare(strict_types=1);

namespace App\Components\Groups\Wirekit;

use App\Components\Contracts\Component;
use App\Components\Options\ContainerOptions;
use App\Components\Options\Enums\Items;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

class WirekitForms implements Component
{
    use IsGroup;

    public const NAME = 'WireKit Forms';

    public function items(): array
    {
        return [
            self::input(),
            self::select(),
            self::textarea(),
            self::checkbox(),
            self::radio(),
            self::toggle(),
            self::fileUpload(),
            self::validation(),
        ];
    }

    public function options(): GroupOptions
    {
        return new GroupOptions(
            container: new ContainerOptions(
                flexColumn: true,
                items: Items::Stretch,
            ),
        );
    }

    public static function input(): BackendComponent
    {
        return (new WirekitBackendComponent(WirekitComponentEnum::INPUT))
            ->setAttribute('label', 'Full name')
            ->setAttribute('name', 'name')
            ->setAttribute('placeholder', 'Jane Doe')
            ->setAttribute('hint', 'As it appears on your ID.');
    }

    public static function select(): BackendComponent
    {
        return (new WirekitBackendComponent(WirekitComponentEnum::SELECT))
            ->setAttribute('label', 'Country')
            ->setAttribute('name', 'country')
            ->setAttribute('placeholder', 'Choose a country')
            ->setProp('options', [
                'es' => 'Spain',
                'fr' => 'France',
                'de' => 'Germany',
            ]);
    }

    public static function textarea(): BackendComponent
    {
        return (new WirekitBackendComponent(WirekitComponentEnum::TEXTAREA))
            ->setAttribute('label', 'Message')
            ->setAttribute('name', 'message')
            ->setAttribute('placeholder', 'Tell us what you need.')
            ->setAttribute('rows', '3');
    }

    public static function checkbox(): BackendComponent
    {
        return (new WirekitBackendComponent(WirekitComponentEnum::CHECKBOX))
            ->setAttribute('label', 'Email me product updates')
            ->setAttribute('name', 'updates');
    }

    public static function radio(): BackendComponent
    {
        return (new WirekitBackendComponent(WirekitComponentEnum::RADIO))
            ->setAttribute('label', 'Starter plan')
            ->setAttribute('name', 'plan')
            ->setAttribute('value', 'starter');
    }

    public static function toggle(): BackendComponent
    {
        return (new WirekitBackendComponent(WirekitComponentEnum::TOGGLE))
            ->setAttribute('label', 'Two-factor authentication')
            ->setAttribute('name', 'two_factor')
            ->setAttribute('hint', 'Ask for a code when signing in.');
    }

    public static function fileUpload(): BackendComponent
    {
        return (new WirekitBackendComponent(WirekitComponentEnum::FILE_UPLOAD))
            ->setAttribute('name', 'avatar')
            ->setAttribute('accept', 'image/*');
    }

    public static function validation(): BackendComponent
    {
        return (new WirekitBackendComponent(WirekitComponentEnum::INPUT))
            ->setAttribute('label', 'Work email')
            ->setAttribute('name', 'work_email')
            ->setAttribute('type', 'email')
            ->setAttribute('error', 'Enter a valid work email.');
    }
}
