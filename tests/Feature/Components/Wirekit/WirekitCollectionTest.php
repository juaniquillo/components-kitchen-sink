<?php

declare(strict_types=1);

use App\Components\Groups\Wirekit\WirekitAccordions;
use App\Components\Groups\Wirekit\WirekitBadges;
use App\Components\Groups\Wirekit\WirekitButtons;
use App\Components\Groups\Wirekit\WirekitCards;
use App\Components\Groups\Wirekit\WirekitDrawers;
use App\Components\Groups\Wirekit\WirekitForms;
use App\Components\Groups\Wirekit\WirekitModals;
use App\Components\Groups\Wirekit\WirekitTables;
use App\Components\Groups\Wirekit\WirekitTabs;
use App\Components\RouteCollectionGroup;

it('registers every wirekit group in the collection', function () {
    $group = RouteCollectionGroup::get('wirekit');

    expect($group)->not->toBeNull()
        ->and($group['name'])->toBe('WireKit')
        ->and(iterator_to_array($group['components']))->toEqualCanonicalizing([
            new WirekitButtons,
            new WirekitBadges,
            new WirekitCards,
            new WirekitForms,
            new WirekitModals,
            new WirekitDrawers,
            new WirekitTabs,
            new WirekitAccordions,
            new WirekitTables,
        ]);
});

it('renders every wirekit group on the wirekit page', function () {
    $this->get('/components/wirekit')
        ->assertOk()
        ->assertSee('WireKit')
        ->assertSee('WireKit Buttons')
        ->assertSee('WireKit Badges')
        ->assertSee('WireKit Cards')
        ->assertSee('WireKit Forms')
        ->assertSee('WireKit Modals')
        ->assertSee('WireKit Drawers')
        ->assertSee('WireKit Tabs')
        ->assertSee('WireKit Accordions')
        ->assertSee('WireKit Tables')
        ->assertSee('Open modal')
        ->assertSee('Overview panel rendered from a named slot.');
});
