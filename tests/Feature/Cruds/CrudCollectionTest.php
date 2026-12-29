<?php

declare(strict_types=1);

use App\Components\Options\GroupOptions;
use App\Cruds\Contracts\Crud;
use App\Cruds\CrudBox;
use App\Cruds\CrudCollection;
use App\Cruds\Squema\Flux\FluxCrud;
use App\Showcase\Contracts\Group;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

it('exposes every crud schema as a group box', function () {
    $boxes = CrudCollection::list();

    expect(array_keys($boxes))->toEqualCanonicalizing([
        'unstyled',
        'simple_crud',
        'flux',
        'input_group',
    ]);

    foreach ($boxes as $identifier => $box) {
        expect($box)->toBeInstanceOf(CrudBox::class)
            ->and($box)->toBeInstanceOf(Group::class)
            ->and($box->identifier())->toBe($identifier)
            ->and($box->name())->not->toBe('')
            ->and($box->options())->toBeInstanceOf(GroupOptions::class)
            ->and($box->options()->container->disableFlex)->toBeTrue()
            ->and($box->examples())->toBe([])
            ->and(is_subclass_of($box->crud(), Crud::class))->toBeTrue();

        $items = $box->items();

        expect($items)->toHaveCount(1)
            ->and($items[0])->toBeInstanceOf(BackendComponent::class);
    }
});

it('finds a crud box by identifier', function () {
    $box = CrudCollection::getCrudByIdentifier('flux');

    expect($box)->toBeInstanceOf(CrudBox::class)
        ->and($box->crud())->toBe(FluxCrud::class)
        ->and(CrudCollection::getCrudByIdentifier('missing'))->toBeNull();
});

it('renders each crud through the shared box partial in two columns', function () {
    $html = $this->get('/cruds')
        ->assertOk()
        ->getContent();

    expect($html)
        ->toContain('md:grid-cols-2')
        ->toContain('flex flex-col')
        ->toContain('component-box-bg')
        ->toContain('p-sm flex-1')
        ->toContain('component-box-h2')
        ->toContain('id="unstyled"')
        ->toContain('id="simple_crud"')
        ->toContain('id="flux"')
        ->toContain('id="input_group"')
        ->toContain('Unstyled Crud')
        ->toContain('Simple Themed Crud')
        ->toContain('Flux Crud')
        ->toContain('Input Group WC');

    expect(substr_count($html, 'name="_token"'))->toBe(4)
        ->and(substr_count($html, 'action="'))->toBe(4);
});

it('validates a crud submission through its box identifier', function () {
    $this->post('/cruds', ['identifier' => 'missing'])->assertNotFound();

    $this->post('/cruds', [
        'identifier' => 'unstyled',
        'email_unstyled' => 'jane@example.com',
    ])
        ->assertRedirect()
        ->assertSessionHas('success_unstyled');
});
