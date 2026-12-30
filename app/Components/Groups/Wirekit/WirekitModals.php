<?php

declare(strict_types=1);

namespace App\Components\Groups\Wirekit;

use App\Components\Contracts\Component;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;
use Juaniquillo\WirekitBackendComponents\Factories\WirekitComponentFactory;
use Juaniquillo\WirekitBackendComponents\Utils\WirekitOverlayUtil;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

class WirekitModals implements Component
{
    use IsGroup;

    public const NAME = 'WireKit Modals';

    public function items(): array
    {
        return [
            self::modal(),
            self::alertDialog(),
        ];
    }

    public function options(): GroupOptions
    {
        return new GroupOptions;
    }

    public static function modal(): BackendComponent
    {
        return WirekitOverlayUtil::make(
            root: WirekitComponentEnum::MODAL,
            content: 'Update your profile details and save the changes.',
            trigger: WirekitComponentFactory::make(WirekitComponentEnum::BUTTON)
                ->setContent('Open modal')
                ->setAttribute('intent', 'primary'),
            title: 'Edit profile',
            description: 'Make changes below.',
            footer: [
                WirekitComponentFactory::make(WirekitComponentEnum::MODAL_CLOSE)
                    ->setContent(
                        WirekitComponentFactory::make(WirekitComponentEnum::BUTTON)
                            ->setContent('Save changes')
                            ->setAttribute('type', 'submit')
                    ),
            ],
        )->getComponent();
    }

    public static function alertDialog(): BackendComponent
    {
        return WirekitOverlayUtil::make(
            root: WirekitComponentEnum::ALERT_DIALOG,
            content: 'This action cannot be undone.',
            trigger: WirekitComponentFactory::make(WirekitComponentEnum::BUTTON)
                ->setContent('Delete account')
                ->setAttribute('intent', 'danger'),
            title: 'Are you sure?',
            description: 'Deleting your account is permanent.',
            footer: [
                WirekitComponentFactory::make(WirekitComponentEnum::ALERT_DIALOG_CANCEL)
                    ->setContent(
                        WirekitComponentFactory::make(WirekitComponentEnum::BUTTON)
                            ->setContent('Cancel')
                            ->setAttribute('intent', 'neutral')
                            ->setAttribute('surface', 'outline')
                    ),
                WirekitComponentFactory::make(WirekitComponentEnum::BUTTON)
                    ->setContent('Delete')
                    ->setAttribute('intent', 'danger'),
            ],
        )->getComponent();
    }
}
