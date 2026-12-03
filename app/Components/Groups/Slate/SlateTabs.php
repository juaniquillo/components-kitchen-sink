<?php

declare(strict_types=1);

namespace App\Components\Groups\Slate;

use App\Components\Contracts\Component;
use App\Components\Options\ContainerOptions;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\Factories\ComponentFactory;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;
use Juaniquillo\SlateBackendComponents\Utils\SlateTabsUtil;

class SlateTabs implements Component
{
    use IsGroup;

    const NAME = 'Slate Tabs';

    public function items(): array
    {
        return [
            self::simple(),
        ];
    }

    public function options(): GroupOptions
    {
        return new GroupOptions(
            container: new ContainerOptions(flexColumn: false),
        );
    }

    public static function simple(): BackendComponent
    {
        return SlateTabsUtil::make(
            tabs: [
                'account' => [
                    'label' => 'Account',
                    'content' => ComponentFactory::make(ComponentEnum::DIV)
                        ->setTheme('text', 'center')
                        ->setContent('This is account'),
                ],
                'password' => [
                    'label' => 'Password',
                    'content' => ComponentFactory::make(ComponentEnum::DIV)
                        ->setTheme('text', 'center')
                        ->setContent('This is password'),
                ],
            ],
            defaultValue: null,
        )->getComponent()->setAttribute('default-value', 'account');
    }
}
