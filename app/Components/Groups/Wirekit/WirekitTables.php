<?php

declare(strict_types=1);

namespace App\Components\Groups\Wirekit;

use App\Components\Contracts\Component;
use App\Components\Options\BoxOptions;
use App\Components\Options\ContainerOptions;
use App\Components\Options\Enums\Overflow;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\BackendComponents\Utils\CellBag;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;
use Juaniquillo\WirekitBackendComponents\Utils\WirekitUITableUtil;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

class WirekitTables implements Component
{
    use IsGroup;

    public const NAME = 'WireKit Tables';

    public function items(): array
    {
        return [
            self::basic(),
            self::withBadges(),
        ];
    }

    public function options(): GroupOptions
    {
        return new GroupOptions(
            container: new ContainerOptions(disableFlex: true),
            box: new BoxOptions(overflow: Overflow::Hidden),
        );
    }

    public static function basic(): BackendComponent
    {
        return WirekitUITableUtil::make(
            head: ['Invoice', 'Status', 'Amount'],
            body: [
                ['INV-1042', 'Paid', '€1,240.00'],
                ['INV-1043', 'Pending', '€860.00'],
                ['INV-1044', 'Overdue', '€420.00'],
            ],
        )->getComponent();
    }

    public static function withBadges(): BackendComponent
    {
        return WirekitUITableUtil::make(
            head: ['Invoice', 'Status', 'Amount'],
            body: [
                [
                    'INV-1042',
                    new CellBag(
                        content: self::badge('Paid', 'success'),
                        attributes: ['data-status' => 'paid'],
                    ),
                    '€1,240.00',
                ],
                [
                    'INV-1043',
                    new CellBag(
                        content: self::badge('Pending', 'warning'),
                        attributes: ['data-status' => 'pending'],
                    ),
                    '€860.00',
                ],
                [
                    'INV-1044',
                    new CellBag(
                        content: self::badge('Overdue', 'danger'),
                        attributes: ['data-status' => 'overdue'],
                    ),
                    '€420.00',
                ],
            ],
        )->getComponent();
    }

    private static function badge(string $label, string $intent): BackendComponent
    {
        return (new WirekitBackendComponent(WirekitComponentEnum::BADGE))
            ->setContent($label)
            ->setAttribute('intent', $intent);
    }
}
