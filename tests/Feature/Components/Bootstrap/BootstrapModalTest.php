<?php

declare(strict_types=1);

use App\Components\Groups\Bootstrap\BootstrapModal;

function bootstrapModalXPath(string $html): DOMXPath
{
    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    return new DOMXPath($dom);
}

it('renders the default modal with an accessible trigger and dismiss controls', function () {
    $html = (string) $this->blade('{{ $modal }}', ['modal' => BootstrapModal::default()]);
    $xpath = bootstrapModalXPath($html);

    $trigger = $xpath->query('//button[@data-bs-toggle="modal"][@data-bs-target="#bootstrap-modal-default"]')->item(0);

    expect($trigger)->toBeInstanceOf(DOMElement::class)
        ->and($trigger->getAttribute('type'))->toBe('button')
        ->and(trim($trigger->textContent))->toBe('Launch demo modal');

    $modal = $xpath->query('//div[@id="bootstrap-modal-default"]')->item(0);

    expect($modal)->toBeInstanceOf(DOMElement::class)
        ->and($modal->getAttribute('class'))->toContain('modal fade')
        ->and($modal->getAttribute('tabindex'))->toBe('-1')
        ->and($modal->getAttribute('aria-hidden'))->toBe('true')
        ->and($modal->getAttribute('aria-labelledby'))->toBe('bootstrap-modal-default-title');

    $title = $xpath->query('.//h1[@id="bootstrap-modal-default-title"]', $modal)->item(0);

    expect($title)->toBeInstanceOf(DOMElement::class)
        ->and($title->getAttribute('class'))->toContain('modal-title')
        ->and($title->getAttribute('class'))->toContain('fs-5')
        ->and(trim($title->textContent))->toBe('Modal title');

    $headerClose = $xpath->query('.//div[@class="modal-header"]//button[@data-bs-dismiss="modal"][@aria-label="Close"]', $modal)->item(0);

    expect($headerClose)->toBeInstanceOf(DOMElement::class)
        ->and($headerClose->getAttribute('class'))->toContain('btn-close')
        ->and($headerClose->getAttribute('type'))->toBe('button');

    $body = $xpath->query('.//div[@class="modal-body"]', $modal)->item(0);

    expect($body)->toBeInstanceOf(DOMElement::class)
        ->and(trim($body->textContent))->toBe('Modal body text goes here.');

    $footerClose = $xpath->query('.//div[@class="modal-footer"]//button[@data-bs-dismiss="modal"][not(@aria-label)]', $modal)->item(0);

    expect($footerClose)->toBeInstanceOf(DOMElement::class)
        ->and(trim($footerClose->textContent))->toBe('Close')
        ->and($footerClose->getAttribute('class'))->toBe('btn btn-secondary');

    $action = $xpath->query('.//div[@class="modal-footer"]//button[not(@data-bs-dismiss)]', $modal)->item(0);

    expect($action)->toBeInstanceOf(DOMElement::class)
        ->and(trim($action->textContent))->toBe('Save changes')
        ->and($action->getAttribute('class'))->toBe('btn btn-primary');
});

it('renders the positioned, scrollable, static and fullscreen modal variants', function () {
    $variants = [
        'centered' => ['bootstrap-modal-centered', 'modal-dialog modal-dialog-centered', 'Launch centered modal'],
        'scrollable' => ['bootstrap-modal-scrollable', 'modal-dialog modal-dialog-centered modal-dialog-scrollable', 'Launch scrollable modal'],
        'staticBackdrop' => ['bootstrap-modal-static', 'modal-dialog', 'Launch static backdrop modal'],
        'fullscreen' => ['bootstrap-modal-fullscreen', 'modal-dialog modal-fullscreen', 'Launch fullscreen modal'],
    ];

    foreach ($variants as $method => [$id, $dialogClass, $triggerLabel]) {
        $html = (string) $this->blade('{{ $modal }}', ['modal' => BootstrapModal::{$method}()]);
        $xpath = bootstrapModalXPath($html);

        $trigger = $xpath->query('//button[@data-bs-target="#'.$id.'"]')->item(0);

        expect($trigger)->toBeInstanceOf(DOMElement::class)
            ->and(trim($trigger->textContent))->toBe($triggerLabel);

        $modal = $xpath->query('//div[@id="'.$id.'"]')->item(0);
        $dialog = $xpath->query('.//div[contains(concat(" ", normalize-space(@class), " "), " modal-dialog ")]', $modal)->item(0);

        expect($modal)->toBeInstanceOf(DOMElement::class)
            ->and($dialog)->toBeInstanceOf(DOMElement::class)
            ->and($dialog->getAttribute('class'))->toBe($dialogClass);
    }

    $staticXPath = bootstrapModalXPath((string) $this->blade('{{ $modal }}', ['modal' => BootstrapModal::staticBackdrop()]));
    $staticModal = $staticXPath->query('//div[@id="bootstrap-modal-static"]')->item(0);

    expect($staticModal)->toBeInstanceOf(DOMElement::class)
        ->and($staticModal->getAttribute('data-bs-backdrop'))->toBe('static')
        ->and($staticModal->getAttribute('data-bs-keyboard'))->toBe('false');

    $staticAction = $staticXPath->query('.//div[@class="modal-footer"]//button[not(@data-bs-dismiss)]', $staticModal)->item(0);

    expect($staticAction)->toBeInstanceOf(DOMElement::class)
        ->and(trim($staticAction->textContent))->toBe('Understood');

    $scrollXPath = bootstrapModalXPath((string) $this->blade('{{ $modal }}', ['modal' => BootstrapModal::scrollable()]));
    $scrollParagraphs = $scrollXPath->query('//div[@id="bootstrap-modal-scrollable"]//div[@class="modal-body"]/p');
    $lengths = [];

    foreach ($scrollParagraphs as $paragraph) {
        $lengths[] = strlen(trim($paragraph->textContent));
    }

    expect($scrollParagraphs->length)->toBe(12)
        ->and(min($lengths))->toBeLessThan(50)
        ->and(max($lengths))->toBeGreaterThan(300);
});

it('renders each modal size with its own target and dialog class', function () {
    $html = (string) $this->blade('{{ $modals }}', ['modals' => BootstrapModal::sizes()]);
    $xpath = bootstrapModalXPath($html);

    $sizes = [
        'bootstrap-modal-sm' => ['modal-dialog modal-sm', 'Launch small modal'],
        'bootstrap-modal-md' => ['modal-dialog', 'Launch default modal'],
        'bootstrap-modal-lg' => ['modal-dialog modal-lg', 'Launch large modal'],
        'bootstrap-modal-xl' => ['modal-dialog modal-xl', 'Launch extra large modal'],
    ];

    $ids = [];

    foreach ($sizes as $id => [$dialogClass, $triggerLabel]) {
        $trigger = $xpath->query('//button[@data-bs-target="#'.$id.'"]')->item(0);
        $modal = $xpath->query('//div[@id="'.$id.'"]')->item(0);

        expect($trigger)->toBeInstanceOf(DOMElement::class)
            ->and(trim($trigger->textContent))->toBe($triggerLabel)
            ->and($modal)->toBeInstanceOf(DOMElement::class);

        $title = $xpath->query('.//h1', $modal)->item(0);
        $ids[] = $modal->getAttribute('id');

        expect($title)->toBeInstanceOf(DOMElement::class)
            ->and($title->getAttribute('id'))->toBe($modal->getAttribute('aria-labelledby'));

        $dialog = $xpath->query('.//div[contains(concat(" ", normalize-space(@class), " "), " modal-dialog ")]', $modal)->item(0);

        expect($dialog)->toBeInstanceOf(DOMElement::class)
            ->and($dialog->getAttribute('class'))->toBe($dialogClass);
    }

    expect($ids)->toBe(array_values(array_unique($ids)));
});

it('renders the modal group on the bootstrap components route', function () {
    $this->get('/components/bootstrap')
        ->assertOk()
        ->assertSee('Bootstrap Modals');
});
