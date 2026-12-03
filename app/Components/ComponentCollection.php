<?php

declare(strict_types=1);

namespace App\Components;

use App\Components\Contracts\Component;
use ArrayIterator;
use Countable;
use IteratorAggregate;
use Traversable;

/**
 * An ordered set of groups. It is the collection: iterate it directly,
 * count it directly, no list() and no adapters.
 *
 * @implements IteratorAggregate<int, Component>
 */
final class ComponentCollection implements Countable, IteratorAggregate
{
    /** @var array<int, Component> */
    private array $collection = [];

    public static function make(): static
    {
        return new self;
    }

    public function addComponent(Component $component): static
    {
        $this->collection[] = $component;

        return $this;
    }

    public function addComponents(array $components): static
    {
        foreach ($components as $component) {
            $this->addComponent($component);
        }

        return $this;
    }

    public function count(): int
    {
        return count($this->collection);
    }

    /** @return Traversable<int, Component> */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->collection);
    }
}
