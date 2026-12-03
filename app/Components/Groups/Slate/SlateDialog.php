<?php

declare(strict_types=1);

namespace App\Components\Groups\Slate;

use App\Components\Contracts\Component;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;
use Juaniquillo\SlateBackendComponents\Factories\SlateComponentFactory;
use Juaniquillo\SlateBackendComponents\SlateComponentEnum;
use Juaniquillo\SlateBackendComponents\Utils\SlateOverlayUtil;

class SlateDialog implements Component
{
    use IsGroup;

    const NAME = 'Slate Dialogs';

    public function items(): array
    {
        return [
            self::simple(),
            self::confirm(),
        ];
    }

    public function options(): GroupOptions
    {
        return new GroupOptions;
    }

    public static function simple(): BackendComponent
    {
        return SlateOverlayUtil::make(
            root: SlateComponentEnum::DIALOG,
            content: 'Yo, I\'m here',
            trigger: SlateComponentFactory::make(SlateComponentEnum::BUTTON)
                ->setContent('Open'),
            title: 'Cure Dialog',
        )->getComponent();
    }

    public static function confirm(): BackendComponent
    {
        return SlateOverlayUtil::make(
            root: SlateComponentEnum::DIALOG,
            content: [],
            trigger: SlateComponentFactory::make(SlateComponentEnum::BUTTON)
                ->setAttribute('variant', 'outline')
                ->setContent('Open'),
            title: 'Are you sure?',
            description: 'This action cannot be undone.',
            footer: [
                SlateComponentFactory::make(SlateComponentEnum::DIALOG_CLOSE)
                    ->setContent(
                        SlateComponentFactory::make(SlateComponentEnum::BUTTON)
                            ->setContent('Cancel')
                    ),
            ],
        )
            ->setShowCloseButton(false)
            ->getComponent();
    }
}
