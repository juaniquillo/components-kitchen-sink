<?php

declare(strict_types=1);

namespace App\DesignSystem\Boxes;

use App\DesignSystem\Boxes\Concerns\IsDesignSystemBox;
use App\DesignSystem\Boxes\Contracts\Box;
use App\DesignSystem\Examples\Example;
use Juaniquillo\BackendDesignSystem\Components\Badge;
use Juaniquillo\BackendDesignSystem\Components\Inline;
use Juaniquillo\BackendDesignSystem\Designs\Design;

final class Badges implements Box
{
    use IsDesignSystemBox;

    public const NAME = 'Badges';

    public function components(Design $design): array
    {
        return [
            Badge::make($design)->label('Default'),
            Badge::make($design)->label('Active')->variant(Badge::SUCCESS),
            Badge::make($design)->label('New')->variant(Badge::INFO),
            Badge::make($design)->label('Expiring')->variant(Badge::WARNING),
            Badge::make($design)->label('Failed')->variant(Badge::DANGER),
        ];
    }

    /**
     * @return array<int, Example>
     */
    public function examples(): array
    {
        return [
            new Example(
                'Row statuses',
                'Badges carry state inside data, so the text stays short.',
                fn (Design $design): Inline => Inline::make($design)->children([
                    Badge::make($design)->label('Paid')->variant(Badge::SUCCESS),
                    Badge::make($design)->label('Open'),
                    Badge::make($design)->label('Overdue')->variant(Badge::WARNING),
                    Badge::make($design)->label('Failed')->variant(Badge::DANGER),
                ]),
            ),
        ];
    }
}
