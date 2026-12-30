<?php

declare(strict_types=1);

namespace App\Components\Groups\Wirekit;

use App\Components\Contracts\Component;
use App\Components\Options\GroupOptions;
use App\Showcase\Concerns\IsGroup;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

class WirekitCards implements Component
{
    use IsGroup;

    public const NAME = 'WireKit Cards';

    public function items(): array
    {
        return [
            self::basic(),
            self::withFooter(),
            self::elevated(),
            self::flat(),
            self::linked(),
        ];
    }

    public function options(): GroupOptions
    {
        return new GroupOptions;
    }

    public static function basic(): BackendComponent
    {
        return self::card()->setContents([
            self::header('Recent customers'),
            self::body('Your latest customer activity appears here.'),
        ]);
    }

    public static function withFooter(): BackendComponent
    {
        return self::card()->setContents([
            self::header('Invoice #1042'),
            self::body('Due on 30 December 2026.'),
            (new WirekitBackendComponent(WirekitComponentEnum::CARD_FOOTER))
                ->setContent(
                    (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
                        ->setContent('View invoice')
                        ->setAttribute('intent', 'neutral')
                        ->setAttribute('surface', 'outline')
                ),
        ]);
    }

    public static function elevated(): BackendComponent
    {
        return self::card()
            ->setAttribute('surface', 'elevated')
            ->setContents([
                self::header('Monthly report'),
                self::body('Revenue is up 12% compared with last month.'),
            ]);
    }

    public static function flat(): BackendComponent
    {
        return self::card()
            ->setAttribute('surface', 'flat')
            ->setContents([
                self::header('Workspace settings'),
                self::body('Manage members, billing and integrations.'),
            ]);
    }

    public static function linked(): BackendComponent
    {
        return self::card()
            ->setAttribute('href', '#cards')
            ->setContents([
                self::header('Billing', 'Update your payment method'),
                self::body('Open the billing section to change your plan.'),
            ]);
    }

    private static function card(): WirekitBackendComponent
    {
        return new WirekitBackendComponent(WirekitComponentEnum::CARD);
    }

    private static function header(string $title, ?string $description = null): WirekitBackendComponent
    {
        $header = (new WirekitBackendComponent(WirekitComponentEnum::CARD_HEADER))
            ->setContent($title);

        if ($description !== null) {
            $header->setAttribute('description', $description);
        }

        return $header;
    }

    private static function body(string $content): WirekitBackendComponent
    {
        return (new WirekitBackendComponent(WirekitComponentEnum::CARD_BODY))
            ->setContent($content);
    }
}
