<?php

declare(strict_types=1);

namespace App\Components\Groups\Wirekit;

use App\Components\Contracts\Component;
use App\Components\Options\ContainerOptions;
use App\Components\Options\Enums\Items;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;
use Juaniquillo\WirekitBackendComponents\Utils\WirekitAccordionUtil;

class WirekitAccordions implements Component
{
    use IsGroup;

    public const NAME = 'WireKit Accordions';

    public function items(): array
    {
        return [
            self::single(),
            self::multiple(),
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

    public static function single(): BackendComponent
    {
        return WirekitAccordionUtil::make(
            items: [
                'shipping' => [
                    'title' => 'Shipping',
                    'content' => 'Ships in 2–3 business days.',
                    'open' => true,
                ],
                'returns' => [
                    'title' => 'Returns',
                    'content' => '30-day returns on every order.',
                ],
                'warranty' => [
                    'title' => 'Warranty',
                    'content' => 'Two-year limited warranty.',
                ],
            ],
            mode: 'single',
        )->getComponent();
    }

    public static function multiple(): BackendComponent
    {
        return WirekitAccordionUtil::make(
            items: [
                'billing' => [
                    'title' => 'Billing address',
                    'content' => '123 Market Street, San Francisco, CA.',
                    'open' => true,
                ],
                'payment' => [
                    'title' => 'Payment method',
                    'content' => 'Visa ending in 4242.',
                    'open' => true,
                ],
            ],
            mode: 'multiple',
        )->getComponent();
    }
}
