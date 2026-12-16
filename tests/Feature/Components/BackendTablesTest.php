<?php

declare(strict_types=1);

use App\Components\Groups\BackendComponent\BackendTables;

it('disables the flex row on its container', function () {
    expect((new BackendTables)->options()->container->disableFlex)->toBeTrue();
});

it('renders a plain table', function () {
    $html = (string) $this->blade('{{ $table }}', ['table' => BackendTables::plain()]);

    expect($html)->toContain('<table')
        ->toContain('dark:text-zinc-100')
        ->toContain('<th')
        ->toContain('Name')
        ->toContain('<td')
        ->toContain('alice@example.com');
});

it('wraps a table in a spaced container', function () {
    $html = (string) $this->blade('{{ $table }}', ['table' => BackendTables::container([BackendTables::plain()])]);

    expect($html)->toContain('<div')
        ->toContain('mb-3')
        ->toContain('overflow-x-auto')
        ->toContain('<table');
});

it('renders cells with themes, attributes and nested components', function () {
    $html = (string) $this->blade('{{ $table }}', ['table' => BackendTables::cells()]);

    expect($html)->toContain('<table')
        ->toContain('text-teal-900')
        ->toContain('dark:text-teal-100')
        ->toContain('dark:text-cyan-300')
        ->toContain('colspan="3"')
        ->toContain('Two users share the editor role.')
        ->toContain('<caption')
        ->toContain('Team members and their roles.');
});
