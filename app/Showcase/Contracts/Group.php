<?php

declare(strict_types=1);

namespace App\Showcase\Contracts;

use App\Components\Options\GroupOptions;
use App\DesignSystem\Examples\Example;

/**
 * One titled group of renderable things: a gallery box, a component
 * group, anything the box partial can show. The title, the layout
 * options and the items travel together, so new groups only need to
 * implement this contract and register in their collection.
 */
interface Group
{
    public const NAME = '';

    public function name(): string;

    public function options(): GroupOptions;

    /** @return array<array-key, mixed> */
    public function items(): array;

    /** @return array<int, Example> */
    public function examples(): array;
}
