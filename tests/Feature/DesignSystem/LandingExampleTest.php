<?php

declare(strict_types=1);

it('serves the landing page with gallery and theme chrome only', function () {
    $html = $this->get('/design-system/classic/landing')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    // One H1: the hero owns the page.
    $headings = $xpath->query('//h1');

    expect($headings->length)->toBe(1)
        ->and(trim($headings->item(0)->textContent))->toBe('Invoices that pay themselves');

    // A promotion page: no nav, no switchers, no sidebar.
    expect($xpath->query('//nav')->length)->toBe(0)
        ->and($xpath->query('//aside')->length)->toBe(0);

    expect($html)->not->toContain('DesignSwitcher');

    // The shared header: a way back, a labelled design switcher and
    // the theme switch. No navigation bar.
    expect($html)
        ->toContain('← Gallery')
        ->toContain(route('design-system', ['design' => 'classic']))
        ->toContain('>Design<')
        ->toContain('data-appearance-group')
        ->toContain('data-appearance="light"')
        ->toContain('data-appearance="system"')
        ->toContain('data-appearance="dark"')
        ->toContain('theme-switch__button');

    // The hero leads with an eyebrow over a display H1 and a lead
    // paragraph; sections do the same at H2.
    // The feature glyphs live inside their headings: one element,
    // a single text node in the outline, painted with the brand pair.
    expect($xpath->query('//h3//span[contains(@class, "nav-icon--")]')->length)->toBe(3);

    // The glyphs wear the brand pair, not the heading ink.
    foreach (['bolt', 'shield', 'layers'] as $icon) {
        $glyph = $xpath->query('//h3//span[contains(@class, "nav-icon--'.$icon.'")]')->item(0);

        expect($glyph)->toBeInstanceOf(DOMElement::class)
            ->and($glyph->getAttribute('class'))->toContain('text-brand-600')
            ->and($glyph->getAttribute('class'))->toContain('dark:text-brand-300');
    }

    expect($html)
        ->toContain('Invoicing, on autopilot')
        ->toContain('tracking-widest')
        ->toContain('Everything handled');

    // Every section renders.
    // The proof is a band now: eyebrow plus wordmarks between
    // hairlines, not a floating sentence.
    expect($html)
        ->toContain('Trusted by finance teams at')
        ->not->toContain('Trusted by finance teams at Meridian');

    foreach (['Meridian', 'Foundry', 'NorthLoop', 'Copperline'] as $name) {
        expect($html)->toContain($name);
    }

    // Each row carries its own colour, weight and voice from the type
    // theme, one notch larger than the body scale.
    foreach ([
        'meridian' => ['text-sky-600', 'font-bold', 'tracking-[0.2em]'],
        'foundry' => ['text-amber-600', 'font-medium', 'lowercase'],
        'northloop' => ['text-violet-600', 'font-bold', 'tracking-normal'],
        'copperline' => ['text-rose-600', 'font-semibold', 'tracking-[0.14em]'],
    ] as $logo => $classes) {
        expect($html)->toContain('mark-'.$logo);

        foreach ($classes as $class) {
            expect($html)->toContain($class);
        }
    }

    expect($html)
        ->toContain('text-lg')
        ->toContain('h-6 w-6');

    expect($html)->toContain('tracking-[0.2em]');

    expect($html)
        ->toContain('Acme Studio 2.0 is live')
        ->toContain('Chases itself')
        ->toContain('Chases itself')
        ->toContain('Reconciles itself')
        ->toContain('Reports itself')
        ->toContain('Pricing that bills itself')
        ->toContain('Frequently asked questions')
        ->toContain('Get product updates')
        ->toContain('All rights reserved');
});

it('renders the landing page in every design', function () {
    foreach (['base', 'base-dark', 'base-dual', 'classic', 'soft', 'grove', 'signal', 'pop'] as $design) {
        $html = $this->get('/design-system/'.$design.'/landing')->assertOk()->getContent();

        expect($html)->toContain('Invoices that pay themselves');
    }

    $this->get('/design-system/nope/landing')->assertNotFound();
});

it('links out to the main website four times', function () {
    $html = $this->get('/design-system/classic/landing')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    $outbound = $xpath->query('//a[@href="https://example.com"]');

    expect($outbound->length)->toBe(4);

    foreach ($outbound as $link) {
        expect($link->getAttribute('target'))->toBe('_blank')
            ->and($link->getAttribute('rel'))->toBe('noopener noreferrer');
    }

    // The primary CTA stays inside the app.
    expect($html)->toContain(route('design-system.dashboard', ['design' => 'classic']));
});

it('wears the brand through the brand theme', function () {
    $html = $this->get('/design-system/classic/landing')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    // The lockup mark, the hero wash and the footer accent resolve
    // through the brand group, never hardcoded in a view.
    expect($html)
        ->toContain('mark-brand')
        ->toContain('from-brand-100/70')
        ->toContain('bg-brand-600')
        ->toContain('text-brand-700');

    // The CTAs are real links: hero pair, popular plan, footer.
    expect($xpath->query('//a[text()="See it live"]')->length)->toBe(1)
        ->and($xpath->query('//a[text()="Our website"]')->length)->toBe(2);
});

it('previews the product with trend and composition side by side', function () {
    $html = $this->get('/design-system/classic/landing')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    $chart = $xpath->query('//svg[@role="img"][@aria-label="Revenue by month, January to December"]');

    expect($chart->length)->toBe(1);

    // The landing gives the bars room: taller than the dashboard's.
    expect($html)->toContain('h-56 w-full');

    // The same channel mix as the dashboard, from the same array,
    // in its own card with no legend: the donut centre names the total.
    $donut = $xpath->query('//svg[@role="img"][@aria-label="Revenue share by channel"]')->item(0);

    expect($donut)->toBeInstanceOf(DOMElement::class)
        ->and($xpath->query('.//circle', $donut)->length)->toBe(4);

    expect($html)
        ->toContain('Revenue by month')
        ->toContain('Revenue by channel')
        ->not->toContain('Direct · 46%')
        ->not->toContain('Partners · 31%')
        ->not->toContain('Referrals · 23%');

    expect($html)->toContain('nav-icon--bolt')
        ->toContain('nav-icon--shield')
        ->toContain('nav-icon--layers');
});

it('invites the newsletter without a card', function () {
    $html = $this->get('/design-system/classic/landing')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    expect($html)
        ->toContain('Stay in the loop')
        ->toContain('>Get product updates</h2>')
        ->toContain('name="newsletter-email"')
        ->and($xpath->query('//form[contains(@class, "max-w-md") and contains(@class, "text-left") and contains(@class, "w-full")]')->length)->toBe(1);
});

it('toggles pricing between monthly and yearly', function () {
    $html = $this->get('/design-system/classic/landing')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    expect($html)
        ->toContain('x-data')
        ->toContain('yearly = true')
        ->toContain('x-bind:aria-pressed')
        ->toContain('x-bind:class')
        ->toContain('bg-black/5')
        ->toContain("x-text=\"yearly ? '$20/mo' : '$24/mo'\"")
        ->toContain('Billed monthly')
        ->toContain('Billed yearly · $240/yr')
        ->toContain('Starter')
        ->toContain('Team')
        ->toContain('Enterprise')
        ->toContain('Popular');

    // The mode change is visible everywhere, not just the price: the
    // pressed button paints from the design theme, every card carries
    // a live billing caption, and the Team card compares its figures.
    expect($xpath->query('//*[@aria-live="polite"]')->length)->toBe(3)
        ->and($xpath->query('//*[@x-show="yearly"]')->length)->toBe(2);

    expect($html)
        ->toContain('2 months free')
        ->toContain('$24/mo');
});

it('answers five questions with one open', function () {
    $html = $this->get('/design-system/classic/landing')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    expect($xpath->query('//details')->length)->toBe(5)
        ->and($xpath->query('//details[@open]')->length)->toBe(1)
        ->and($xpath->query('//details//summary')->length)->toBe(5);
});

it('subscribes without a 405', function () {
    $html = $this->get('/design-system/classic/landing')->assertOk()->getContent();

    expect($html)
        ->toContain(route('design-system.landing.subscribe', ['design' => 'classic']))
        ->toContain('name="_token"')
        ->toContain('name="newsletter-email"')
        ->toContain('id="newsletter"')
        ->toContain('scroll-mt-24');

    $response = $this->post(route('design-system.landing.subscribe', ['design' => 'soft']), [
        'newsletter-email' => 'sam@example.com',
    ]);

    $response
        ->assertRedirect()
        ->assertSessionHas('landing-notice', 'You are on the list. See you Thursday.');

    // The form sits far below the fold: both outcomes land back on
    // its anchor, with the design preserved.
    expect($response->headers->get('Location'))
        ->toContain('/design-system/soft/landing#newsletter');

    $this->post(route('design-system.landing.subscribe', ['design' => 'classic']), [
        'newsletter-email' => 'not-an-email',
    ])->assertSessionHasErrors('newsletter-email');
});

it('lands on the newsletter with the error after a bad submit', function () {
    $response = $this->post(route('design-system.landing.subscribe', ['design' => 'soft']), [
        'newsletter-email' => 'not-an-email',
    ]);

    $response->assertRedirect();
    $response->assertSessionHasErrors('newsletter-email');

    expect($response->headers->get('Location'))
        ->toContain('/design-system/soft/landing#newsletter');

    $html = $this->get('/design-system/soft/landing')->assertOk()->getContent();

    expect($html)
        ->toContain('must be a valid email address')
        ->toContain('value="not-an-email"');
});

it('shows the subscribe flash through the active design', function () {
    $this->post(route('design-system.landing.subscribe', ['design' => 'classic']), [
        'newsletter-email' => 'sam@example.com',
    ])->assertRedirect();

    $classic = $this->get('/design-system/classic/landing')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$classic.'</body></html>');

    $status = (new DOMXPath($dom))->query('//*[@role="status"]')->item(0);

    expect($status)->toBeInstanceOf(DOMElement::class)
        ->and($status->textContent)->toContain('You are on the list. See you Thursday.')
        ->and($status->getAttribute('class'))->toContain('bg-emerald-50')
        ->and($status->getAttribute('class'))->not->toContain('px-3 py-2');

    $this->post(route('design-system.landing.subscribe', ['design' => 'signal']), [
        'newsletter-email' => 'sam@example.com',
    ])->assertRedirect();

    $signal = $this->get('/design-system/signal/landing')->assertOk()->getContent();

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$signal.'</body></html>');

    $status = (new DOMXPath($dom))->query('//*[@role="status"]')->item(0);

    expect($status)->toBeInstanceOf(DOMElement::class)
        ->and($status->textContent)->toContain('You are on the list. See you Thursday.')
        ->and($status->getAttribute('class'))->toContain('bg-[#d1fae5]')
        ->and($status->getAttribute('class'))->not->toContain('px-3 py-2');
});

it('links the landing page from the gallery', function () {
    $html = $this->get('/design-system')->assertOk()->getContent();

    expect($html)->toContain(route('design-system.landing', ['design' => 'base']));
});
