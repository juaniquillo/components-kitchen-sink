<?php

declare(strict_types=1);

namespace App\Cruds;

use App\Cruds\Squema\Flux\FluxCrud;
use App\Cruds\Squema\InputGroup\InputGroupCrud;
use App\Cruds\Squema\Simple\SimpleCrud;
use App\Cruds\Squema\Unstyled\UnstyledCrud;

final class CrudCollection
{
    /**
     * @param  array<string, mixed>|null  $values
     * @param  array<string, mixed>|null  $errors
     * @return array<string, CrudBox>
     */
    public static function list(?array $values = null, ?array $errors = null): array
    {
        return [
            UnstyledCrud::IDENTIFIER => new CrudBox(UnstyledCrud::class, $values, $errors),
            SimpleCrud::IDENTIFIER => new CrudBox(SimpleCrud::class, $values, $errors),
            FluxCrud::IDENTIFIER => new CrudBox(FluxCrud::class, $values, $errors),
            InputGroupCrud::IDENTIFIER => new CrudBox(InputGroupCrud::class, $values, $errors),
        ];
    }

    /**
     * @param  array<string, mixed>|null  $values
     * @param  array<string, mixed>|null  $errors
     */
    public static function getCrudByIdentifier(string $identifier, ?array $values = null, ?array $errors = null): ?CrudBox
    {
        return self::list(
            values: $values,
            errors: $errors
        )[$identifier] ?? null;
    }
}
