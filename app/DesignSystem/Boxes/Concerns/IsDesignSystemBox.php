<?php

declare(strict_types=1);

namespace App\DesignSystem\Boxes\Concerns;

use App\Components\Options\ContainerOptions;
use App\Components\Options\Enums\Items;
use App\Components\Options\Enums\Justify;
use App\Components\Options\GroupOptions;
use App\DesignSystem\Examples\Example;
use Juaniquillo\BackendDesignSystem\Designs\Design;

/**
 * The container options every gallery box shares.
 *
 * The gallery is left-aligned with the roomier gap, unlike the kitchen-sink
 * groups; a box overrides only what changes (flex off, or a column).
 * Examples default to none; a box with an in-context composition overrides.
 *
 * The design arrives in the constructor so items() needs no arguments:
 * a box built for a design renders for that design, full stop.
 */
trait IsDesignSystemBox
{
    public function __construct(protected readonly Design $design) {}

    public function name(): string
    {
        return static::NAME;
    }

    /** @return array<int, mixed> */
    public function items(): array
    {
        return $this->components($this->design);
    }

    public function options(): GroupOptions
    {
        return self::galleryContainer();
    }

    /**
     * @return array<int, Example>
     */
    public function examples(): array
    {
        return [];
    }

    protected static function flexOffOptions(): GroupOptions
    {
        return self::galleryContainer(disableFlex: true);
    }

    protected static function columnOptions(): GroupOptions
    {
        return self::galleryContainer(flexColumn: true, items: Items::Stretch);
    }

    private static function galleryContainer(
        bool $disableFlex = false,
        bool $flexColumn = false,
        Items $items = Items::Center,
    ): GroupOptions {
        return new GroupOptions(
            container: new ContainerOptions(
                disableFlex: $disableFlex,
                flexColumn: $flexColumn,
                flexGap: 'flex-gap',
                justify: Justify::Start,
                items: $items,
            ),
        );
    }
}
