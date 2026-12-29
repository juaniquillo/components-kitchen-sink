<?php

declare(strict_types=1);

namespace App\Cruds;

use App\Components\Options\ContainerOptions;
use App\Components\Options\GroupOptions;
use App\Cruds\Contracts\Crud;
use App\DesignSystem\Examples\Example;
use App\Showcase\Contracts\Group;

/**
 * Presents one CRUD schema as a showcase group.
 *
 * The schema keeps its static build pipeline; this box gives the collection
 * the same Group contract the component groups and design system boxes use.
 */
final class CrudBox implements Group
{
    /**
     * @param  class-string<Crud>  $crudClass
     * @param  array<string, mixed>|null  $values
     * @param  array<string, mixed>|null  $errors
     */
    public function __construct(
        private readonly string $crudClass,
        private readonly ?array $values = null,
        private readonly ?array $errors = null,
    ) {}

    public function name(): string
    {
        return $this->crudClass::NAME;
    }

    public function identifier(): string
    {
        return $this->crudClass::IDENTIFIER;
    }

    public function description(): ?string
    {
        return $this->crudClass::description();
    }

    /**
     * @return class-string<Crud>
     */
    public function crud(): string
    {
        return $this->crudClass;
    }

    public function options(): GroupOptions
    {
        return new GroupOptions(
            container: new ContainerOptions(disableFlex: true),
        );
    }

    /** @return array<int, mixed> */
    public function items(): array
    {
        return [$this->crudClass::build($this->values, $this->errors)];
    }

    /** @return array<int, Example> */
    public function examples(): array
    {
        return [];
    }
}
