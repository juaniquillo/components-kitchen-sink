<?php

declare(strict_types=1);

namespace App\Showcase\Concerns;

/**
 * The parts every group shares: a name from its NAME constant and no
 * examples unless it has in-context compositions.
 */
trait IsGroup
{
    public function name(): string
    {
        return static::NAME;
    }

    /** @return array<int, mixed> */
    public function examples(): array
    {
        return [];
    }
}
