<?php

declare(strict_types=1);

use App\Components\ComponentCollection;
use App\Components\Options\GroupOptions;
use App\Components\RouteCollectionGroup;
use App\Cruds\CrudBox;
use App\Cruds\CrudCollection;
use App\DesignSystem\Boxes\Contracts\Box;
use App\DesignSystem\DesignSystemCollection;
use App\Showcase\Contracts\Group;
use Juaniquillo\BackendDesignSystem\Designs\Design;

it('unites every collection under one contract', function () {
    $design = app(Design::class);

    $kitchenSink = RouteCollectionGroup::get('flux')['components'];

    $groups = [
        ...DesignSystemCollection::boxes($design),
        ...iterator_to_array($kitchenSink),
        ...array_values(CrudCollection::list()),
    ];

    expect($groups)->not->toBeEmpty();

    foreach ($groups as $group) {
        expect($group)->toBeInstanceOf(Group::class)
            ->and($group->name())->not->toBe('')
            ->and($group->options())->toBeInstanceOf(GroupOptions::class)
            ->and($group->items())->not->toBeEmpty()
            ->and($group->examples())->toBeArray();
    }

    expect($groups[0])->toBeInstanceOf(Box::class)
        ->and($kitchenSink)->toBeInstanceOf(ComponentCollection::class)
        ->and(iterator_to_array($kitchenSink)[0]->examples())->toBe([])
        ->and(end($groups))->toBeInstanceOf(CrudBox::class);
});

it('iterates a group collection directly', function () {
    $groups = RouteCollectionGroup::get('flux')['components'];
    $list = iterator_to_array($groups);

    expect($groups)->toHaveCount(7)
        ->and($list)->toHaveCount(7)
        ->and($list[0]->name())->toBe('Flux UI Buttons');
});

it('renders a group through the box partial', function () {
    $group = new class implements Group
    {
        public function name(): string
        {
            return 'Example';
        }

        public function options(): GroupOptions
        {
            return new GroupOptions;
        }

        public function items(): array
        {
            return ['First', 'Second'];
        }

        public function examples(): array
        {
            return [];
        }
    };

    $html = (string) $this->blade('<x-box :group="$group" />', ['group' => $group]);

    expect($html)
        ->toContain('Example')
        ->toContain('First')
        ->toContain('Second')
        ->toContain('component-box-bg')
        ->toContain('component-box-h2');
});
