<?php

declare(strict_types=1);

use App\DesignSystem\Boxes\Contracts\Box;
use App\DesignSystem\DesignSystemCollection;
use Juaniquillo\BackendDesignSystem\Designs\Design;

it('serves the dashboard in the classic design by default', function () {
    $this->get('/design-system/dashboard')->assertRedirect('/design-system/classic/dashboard');

    $html = $this->get('/design-system/classic/dashboard')->assertOk()->getContent();

    expect($html)
        ->toContain('Overview')
        ->toContain('Total revenue')
        ->toContain('3 invoices are overdue')
        ->toContain('Invite a teammate')
        ->toContain('← Gallery')
        ->toContain('bg-slate-900');
});

it('renders the dashboard in every design', function () {
    // One class per design proves the dashboard reaches the requested theme.
    $expectations = [
        'base' => 'bg-zinc-900',
        'base-dark' => 'bg-zinc-100',
        'base-dual' => 'dark:bg-zinc-100',
        'classic' => 'bg-slate-900',
        'soft' => 'bg-indigo-600',
        'grove' => 'bg-emerald-950',
        'signal' => 'bg-blue-600',
        'pop' => 'bg-blue-600',
    ];

    foreach ($expectations as $design => $token) {
        $html = $this->get('/design-system/'.$design.'/dashboard')
            ->assertOk()
            ->getContent();

        expect($html)->toContain($token);
    }
});

it('404s on an unknown dashboard design', function () {
    $this->get('/design-system/nope/dashboard')->assertNotFound();
});

it('charts revenue with accessible SVGs', function () {
    $html = $this->get('/design-system/classic/dashboard')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    // The bar chart is a labelled image: twelve grouped columns over a baseline.
    $chart = $xpath->query('//svg[@role="img"]')->item(0);

    expect($chart)->toBeInstanceOf(DOMElement::class)
        ->and($chart->getAttribute('aria-label'))->toContain('Revenue')
        ->and($xpath->query('.//rect', $chart)->length)->toBe(24)
        ->and($xpath->query('.//line', $chart)->length)->toBe(1);

    $columns = $xpath->query('.//g[@class="group"]', $chart);

    expect($columns->length)->toBe(12);

    foreach ($columns as $column) {
        expect($xpath->query('.//rect', $column)->length)->toBe(2)
            ->and($xpath->query('.//text', $column)->length)->toBe(1);
    }

    // Hovering a column lifts the bar and the label.
    expect($html)
        ->toContain('group-hover:brightness-110')
        ->toContain('group-hover:opacity-100');

    // The sparkline decorates the KPI number, so it hides from assistive tech.
    $sparkline = $xpath->query('//svg[@aria-hidden="true"]')->item(0);

    expect($sparkline)->toBeInstanceOf(DOMElement::class)
        ->and($xpath->query('.//polyline', $sparkline)->length)->toBe(1);

    // Both charts inherit the card colour; nothing hardcodes a hex fill.
    expect($html)
        ->toContain('fill="currentColor"')
        ->toContain('+18.2% vs last year');
});

it('paints charts from the design chart theme', function () {
    $classic = $this->get('/design-system/classic/dashboard')->assertOk()->getContent();

    expect($classic)
        ->toContain('fill-blue-600')
        ->toContain('stroke-blue-600')
        ->toContain('fill-blue-200')
        ->toContain('stroke-slate-300');

    // The ladder holds: display H1 over small card titles.
    expect($classic)
        ->toContain('lg:text-5xl')
        ->toContain('text-lg font-semibold');

    $soft = $this->get('/design-system/soft/dashboard')->assertOk()->getContent();

    expect($soft)
        ->toContain('fill-indigo-600')
        ->toContain('stroke-indigo-600');

    // Bundled designs ship no chart theme, so the charts fall back to
    // the card's text colour.
    $dual = $this->get('/design-system/base-dual/dashboard')->assertOk()->getContent();

    expect($dual)
        ->toContain('fill-current')
        ->not->toContain('fill-blue-600')
        ->not->toContain('fill-indigo-600');
});

it('pairs the bar chart with a channel donut', function () {
    $html = $this->get('/design-system/classic/dashboard')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    $donut = $xpath->query('//svg[@role="img"][@aria-label="Revenue share by channel"]')->item(0);

    expect($donut)->toBeInstanceOf(DOMElement::class)
        ->and($xpath->query('.//circle', $donut)->length)->toBe(4)
        ->and($xpath->query('.//circle[@stroke-dasharray]', $donut)->length)->toBe(3)
        ->and($xpath->query('.//text', $donut)->length)->toBe(2);

    expect($html)
        ->toContain('Revenue by channel')
        ->toContain('Direct · 46%')
        ->toContain('Partners · 31%')
        ->toContain('Referrals · 23%')
        ->toContain('Total €48.3k');
});

it('paints the donut from the design chart theme', function () {
    $classic = $this->get('/design-system/classic/dashboard')->assertOk()->getContent();

    expect($classic)->toContain('stroke-blue-600');

    $soft = $this->get('/design-system/soft/dashboard')->assertOk()->getContent();

    expect($soft)->toContain('stroke-indigo-600');

    // Bundled designs ship no chart theme, so the donut falls back to
    // the card's text colour.
    $dual = $this->get('/design-system/base-dual/dashboard')->assertOk()->getContent();

    expect($dual)
        ->toContain('stroke-current')
        ->toContain('bg-current');
});

it('wires the invoice tabs as a real tablist', function () {
    $html = $this->get('/design-system/classic/dashboard')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    $tablist = $xpath->query('//*[@role="tablist"][@aria-label="Invoice filters"]');

    expect($tablist->length)->toBe(1);

    $tabs = $xpath->query('//*[@role="tab"]');
    $panels = $xpath->query('//*[@role="tabpanel"]');

    expect($tabs->length)->toBe(4)
        ->and($panels->length)->toBe(4);

    // Every tab controls a panel that exists, and Alpine owns the state.
    $ids = [];

    foreach ($panels as $panel) {
        $ids[] = $panel->getAttribute('id');
    }

    foreach ($tabs as $tab) {
        expect($ids)->toContain($tab->getAttribute('aria-controls'));
    }

    expect($html)
        ->toContain('x-data')
        ->toContain('x-show')
        ->toContain('x-bind:aria-selected')
        ->toContain('invoice-panel-paid')
        ->toContain('INV-1042');
});

it('shows each invoice filter count on its tab', function () {
    $html = $this->get('/design-system/classic/dashboard')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    $expected = [
        'All' => ['count' => 3, 'spoken' => 'All, 3 invoices'],
        'Paid' => ['count' => 1, 'spoken' => 'Paid, 1 invoice'],
        'Overdue' => ['count' => 1, 'spoken' => 'Overdue, 1 invoice'],
        'Draft' => ['count' => 0, 'spoken' => 'Draft, 0 invoices'],
    ];

    foreach ($expected as $label => $tab) {
        $element = $xpath->query('//*[@role="tab"][@aria-label="'.$tab['spoken'].'"]')->item(0);

        expect($element)->toBeInstanceOf(DOMElement::class, 'Missing the '.$label.' tab.')
            ->and($element->textContent)->toContain($label)
            ->and($element->textContent)->toContain((string) $tab['count']);

        // The count is a badge with its own tooltip, so the tab keeps a
        // short visible label while the number stays explained.
        $badge = $xpath->query('.//*[@title]', $element)->item(0);

        expect($badge)->toBeInstanceOf(DOMElement::class)
            ->and($badge->getAttribute('title'))->toContain((string) $tab['count']);
    }
});

it('rings a notification bell with the unread count', function () {
    foreach (['classic', 'signal'] as $key) {
        $html = $this->get('/design-system/'.$key.'/dashboard')->assertOk()->getContent();

        $dom = new DOMDocument;
        @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

        $xpath = new DOMXPath($dom);

        // The count comes from the overdue filter list, so it cannot drift
        // from the overdue table it points at.
        $bell = $xpath->query('//a[@href="#invoices"][@aria-label="Notifications, 1 unread"]')->item(0);

        expect($bell)->toBeInstanceOf(DOMElement::class, 'Missing the bell in '.$key.'.')
            ->and($bell->textContent)->toContain('1');

        $glyph = $xpath->query('.//*[@aria-hidden="true"]', $bell)->item(0);

        expect($glyph)->toBeInstanceOf(DOMElement::class)
            ->and($glyph->getAttribute('class'))->toContain('nav-icon--bell');

        $badge = $xpath->query('.//*[@title="1 unread notification"]', $bell)->item(0);

        $fill = $key === 'signal' ? 'bg-[#fef2f2]' : 'bg-red-50';

        expect($badge)->toBeInstanceOf(DOMElement::class)
            ->and(trim($badge->textContent))->toBe('1')
            ->and($badge->getAttribute('class'))
            ->toContain('absolute')
            ->toContain('-right-3')
            ->toContain('-top-3')
            ->toContain('rounded-full')
            ->toContain($fill)
            ->not->toContain('rounded-md');

        // The label is the positioning context the badge hangs from.
        $label = $xpath->query('.//*[contains(@class, "nav-icon-label")]', $bell)->item(0);

        expect($label)->toBeInstanceOf(DOMElement::class)
            ->and($label->getAttribute('class'))->toContain('relative');
    }
});

it('reads as an app, not a showcase page', function () {
    $this->get('/design-system/dashboard')->assertRedirect('/design-system/classic/dashboard');
    $this->get('/design-system/dashboard?design=soft')->assertRedirect('/design-system/soft/dashboard');

    $html = $this->get('/design-system/classic/dashboard')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    // One H1: the showcase heading is gone, Overview is the page.
    $headings = $xpath->query('//h1');

    expect($headings->length)->toBe(1)
        ->and(trim($headings->item(0)->textContent))->toBe('Overview');

    // The sidebar marks its section and the top strip links home.
    $current = $xpath->query('//aside//a[@aria-current="page"]')->item(0);

    expect($current)->toBeInstanceOf(DOMElement::class)
        ->and(trim($current->textContent))->toBe('Overview')
        ->and($xpath->query('//header//a[contains(@href, "/design-system/")]')->length)->toBeGreaterThan(0)
        ->and($xpath->query('//aside//a//span[contains(@class, "nav-icon--overview")]')->length)->toBe(1)
        ->and($xpath->query('//aside//a//span[contains(@class, "nav-icon--settings")]')->length)->toBe(1);

    // Full width capped at 6xl and left-aligned; the aside becomes a
    // native dialog sheet on mobile.
    expect($html)
        ->toContain('<div class="px-4 py-6"')
        ->toContain('max-w-6xl')
        ->toContain('id="dashboard-menu"')
        ->toContain('mark-brand')
        ->toContain('Acme Studio')
        ->toContain('aria-label="Menu"')
        ->toContain('aria-haspopup="dialog"')
        ->toContain('aria-controls="dashboard-menu"')
        ->toContain('nav-icon--menu')
        ->toContain('nav-icon--close')
        ->toContain('dashboard-menu-button');

    $menu = $xpath->query('//dialog[@id="dashboard-menu"]')->item(0);

    expect($menu)->toBeInstanceOf(DOMElement::class);

    $close = $xpath->query('//dialog[@id="dashboard-menu"]//button[@aria-label="Close menu"]')->item(0);

    expect($close)->toBeInstanceOf(DOMElement::class);

    $aside = $xpath->query('//aside')->item(0);

    expect($aside)->toBeInstanceOf(DOMElement::class)
        ->and($aside->getAttribute('class'))->toContain('hidden lg:block');
});

it('builds the shell from design links and labels each switcher', function () {
    $html = $this->get('/design-system/classic/dashboard')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    // The sidebar follows the active design: plain links, no pills.
    foreach ($xpath->query('//aside//a') as $link) {
        expect($link->getAttribute('class'))->not->toContain('rounded-full');
    }

    // Design and theme switchers are labelled and no longer adjacent.
    expect($html)
        ->toContain('>Design<')
        ->toContain('>Theme<');

    // Grid columns can shrink, so the table wrapper scrolls instead of
    // the page growing.
    expect($html)
        ->toContain('<div class="min-w-0">')
        ->toContain('<div class="min-w-0 lg:col-span-2">');
});

it('opens the invoice dialog without script', function () {
    $html = $this->get('/design-system/classic/dashboard')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    $dialog = $xpath->query('//dialog[@id="new-invoice"]')->item(0);

    expect($dialog)->toBeInstanceOf(DOMElement::class)
        ->and($dialog->hasAttribute('open'))->toBeFalse();

    $open = $xpath->query('//button[@command="show-modal"][@commandfor="new-invoice"]')->item(0);

    expect($open)->toBeInstanceOf(DOMElement::class)
        ->and(trim($open->textContent))->toBe('New invoice');

    $close = $xpath->query('//button[@command="close"][@commandfor="new-invoice"]')->item(0);

    expect($close)->toBeInstanceOf(DOMElement::class)
        ->and(trim($close->textContent))->toBe('Cancel');

    $create = $xpath->query('//button[@type="submit"][@form="new-invoice-form"]')->item(0);

    expect($create)->toBeInstanceOf(DOMElement::class)
        ->and(trim($create->textContent))->toBe('Create invoice')
        ->and($xpath->query('//form[@id="new-invoice-form"]//input[@name="invoice-client"]')->length)->toBe(1);
});

it('equips the invoices card with a toolbar and pagination', function () {
    $html = $this->get('/design-system/classic/dashboard')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    expect($xpath->query('//input[@name="invoice-search"]')->length)->toBe(1)
        ->and($xpath->query('//select[@name="invoice-status"]')->length)->toBe(1)
        ->and($xpath->query('//a[contains(text(), "View all invoices")]')->length)->toBe(1);

    expect($html)
        ->toContain('Showing 1–3 of 42')
        ->toContain('aria-label="Page 2"');
});

it('covers keyboard tabs, empty states and bar tooltips', function () {
    $html = $this->get('/design-system/classic/dashboard')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    expect($xpath->query('//*[@role="tab"]')->length)->toBe(4)
        ->and($xpath->query('//*[@role="tabpanel"]')->length)->toBe(4)
        ->and($xpath->query('//*[@role="tabpanel"]')->item(3)->textContent)->toContain('No draft invoices.');

    $chart = $xpath->query('//svg[@role="img"][@aria-label="Revenue by month, January to December"]')->item(0);

    expect($chart)->toBeInstanceOf(DOMElement::class)
        ->and($chart->getAttribute('class'))->toBe('w-full');

    expect($html)
        ->toContain('x-on:keydown.arrow-right')
        ->toContain('x-on:keydown.home')
        ->toContain('January · €4.1k')
        ->toContain("\$el.closest('dialog')?.close()");
});

it('styles the tablist from the active design', function () {
    foreach (['base', 'base-dual', 'classic', 'soft', 'grove', 'signal', 'pop'] as $key) {
        $html = $this->get('/design-system/'.$key.'/dashboard')->assertOk()->getContent();

        $dom = new DOMDocument;
        @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

        $xpath = new DOMXPath($dom);
        $tablist = $xpath->query('//*[@role="tablist"]')->item(0);

        expect($tablist)->toBeInstanceOf(DOMElement::class);

        // The container's bottom rule and the list's flex row: without the
        // design's theme manager the strip renders bare and stacks.
        expect($tablist->getAttribute('class'))->toContain('border-b');

        $list = $xpath->query('//*[@role="tablist"]/ul')->item(0);

        expect($list)->toBeInstanceOf(DOMElement::class)
            ->and($list->getAttribute('class'))->toContain('flex');
    }
});

it('gives classic its own canvas', function () {
    $classic = $this->get('/design-system/classic/dashboard')->assertOk()->getContent();

    expect($classic)->toContain('<body class="font-sans antialiased bg-slate-100 dark:bg-slate-900');

    $soft = $this->get('/design-system/soft/dashboard')->assertOk()->getContent();

    expect($soft)->toContain('<body class="font-sans antialiased bg-zinc-100 dark:bg-zinc-900');

    $gallery = $this->get('/design-system/classic')->assertOk()->getContent();

    expect($gallery)->toContain('<div class="bg-slate-100 dark:bg-slate-900 p-sm">');

    $signal = $this->get('/design-system/signal/dashboard')->assertOk()->getContent();

    expect($signal)->toContain('bg-[#f8f8f6] dark:bg-[#0b0b0d]');

    $pop = $this->get('/design-system/pop/dashboard')->assertOk()->getContent();

    expect($pop)->toContain('bg-[#f5f8fd] dark:bg-[#0c1220]');

    $base = $this->get('/design-system')->assertOk()->getContent();

    expect($base)->toContain('component-box-bg');
});

it('renders every box example in every design', function () {
    $boxes = DesignSystemCollection::boxes(app(Design::class));

    $withExamples = array_filter($boxes, fn (Box $box): bool => $box->examples() !== []);

    expect($withExamples)->toHaveCount(6);

    foreach (['base', 'base-dual', 'classic', 'soft', 'grove', 'signal', 'pop'] as $key) {
        config(['backend-design-system.default' => $key]);
        app()->forgetInstance(Design::class);

        $design = app(Design::class);
        $boxes = DesignSystemCollection::boxes($design);

        foreach ($boxes as $box) {
            foreach ($box->examples() as $example) {
                expect($example->component($design)->toHtml())->not->toBe('');
            }
        }
    }
});

it('sends invites and creates invoices without a 405', function () {
    $html = $this->get('/design-system/classic/dashboard')->assertOk()->getContent();

    expect($html)
        ->toContain(route('design-system.dashboard.invite', ['design' => 'classic']))
        ->toContain(route('design-system.dashboard.invoice', ['design' => 'classic']))
        ->toContain('name="_token"');

    $this->post(route('design-system.dashboard.invite', ['design' => 'classic']), [
        'invite-email' => 'sam@example.com',
        'invite-role' => 'member',
    ])
        ->assertRedirect()
        ->assertSessionHas('dashboard-notice', 'Invite sent to sam@example.com.');

    $this->post(route('design-system.dashboard.invoice', ['design' => 'classic']), [
        'invoice-client' => 'Acme',
        'invoice-amount' => '120.50',
    ])
        ->assertRedirect()
        ->assertSessionHas('dashboard-notice', 'Invoice for Acme created.');

    $this->post(route('design-system.dashboard.invite', ['design' => 'classic']), [
        'invite-email' => 'not-an-email',
        'invite-role' => 'member',
    ])->assertSessionHasErrors('invite-email');
});

it('shows the dashboard flash through the active design', function () {
    $this->post(route('design-system.dashboard.invite', ['design' => 'classic']), [
        'invite-email' => 'sam@example.com',
        'invite-role' => 'member',
    ])->assertRedirect();

    $classic = $this->get('/design-system/classic/dashboard')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$classic.'</body></html>');

    $status = (new DOMXPath($dom))->query('//*[@role="status"]')->item(0);

    expect($status)->toBeInstanceOf(DOMElement::class)
        ->and($status->textContent)->toContain('Invite sent to sam@example.com.')
        ->and($status->getAttribute('class'))->toContain('bg-emerald-50')
        ->and($status->getAttribute('class'))->not->toContain('px-3 py-2');

    // Signal carries its own flat success fill, not the emerald tint the
    // blade used to hardcode.
    $this->post(route('design-system.dashboard.invite', ['design' => 'signal']), [
        'invite-email' => 'sam@example.com',
        'invite-role' => 'member',
    ])->assertRedirect();

    $signal = $this->get('/design-system/signal/dashboard')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$signal.'</body></html>');

    $status = (new DOMXPath($dom))->query('//*[@role="status"]')->item(0);

    expect($status)->toBeInstanceOf(DOMElement::class)
        ->and($status->textContent)->toContain('Invite sent to sam@example.com.')
        ->and($status->getAttribute('class'))->toContain('bg-[#d1fae5]')
        ->and($status->getAttribute('class'))->not->toContain('px-3 py-2');
});
