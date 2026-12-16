<?php

declare(strict_types=1);

use App\Components\Groups\Bootstrap\BootstrapTables;

it('disables the flex row and hides overflow', function () {
    $options = (new BootstrapTables)->options();

    expect($options->container->disableFlex)->toBeTrue()
        ->and($options->box->getCSS())->toContain('overflow-hidden');
});

it('renders a basic table with thead and tbody', function () {
    $html = (string) $this->blade('{{ $table }}', ['table' => BootstrapTables::basic()]);

    expect($html)->toContain('<table')
        ->toContain('class="table"')
        ->toContain('table-responsive')
        ->toContain('<thead')
        ->toContain('<tbody')
        ->toContain('Name')
        ->toContain('Email')
        ->toContain('Role')
        ->toContain('Alice')
        ->toContain('alice@example.com')
        ->toContain('Admin');
});

it('renders every table variant with its bootstrap classes and content', function () {
    $variants = [
        'striped' => ['table-striped', 'Diana'],
        'hover' => ['table-hover'],
        'compact' => ['table-sm'],
        'withCaption' => ['<caption', 'List of team members'],
        'withActions' => ['Edit', 'Delete', 'btn-outline-primary', 'btn-outline-danger', 'd-flex gap-1'],
        'darkHeader' => ['table-dark'],
    ];

    foreach ($variants as $variant => $expected) {
        $html = (string) $this->blade('{{ $table }}', ['table' => BootstrapTables::{$variant}()]);

        expect($html)->toContain('<table');

        foreach ($expected as $fragment) {
            expect($html)->toContain($fragment);
        }
    }

    foreach ((new BootstrapTables)->items() as $table) {
        expect((string) $this->blade('{{ $table }}', ['table' => $table]))->toContain('<table');
    }
});
