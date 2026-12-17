<?php

declare(strict_types=1);

use App\Components\Groups\BackendComponent\BackendModals;

it('renders the native dialog fixed and centered in the viewport', function () {
    $html = (string) $this->blade('{{ $modals }}', ['modals' => BackendModals::dialog()]);

    $dom = new DOMDocument;
    @$dom->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');

    $xpath = new DOMXPath($dom);

    $dialog = $xpath->query('//dialog[@id="my-dialog-1"]')->item(0);

    expect($dialog)->toBeInstanceOf(DOMElement::class)
        ->and($dialog->getAttribute('class'))
        ->toContain('fixed')
        ->toContain('inset-0')
        ->toContain('m-auto')
        ->toContain('max-w-lg')
        ->toContain('backdrop:bg-gray-500/75')
        ->toContain('dark:backdrop:bg-gray-900/80')
        ->not->toContain('relative');

    $open = $xpath->query('//button[@command="show-modal"][@commandfor="my-dialog-1"]')->item(0);

    expect($open)->toBeInstanceOf(DOMElement::class)
        ->and($open->getAttribute('type'))->toBe('button')
        ->and(trim($open->textContent))->toBe('Dialog HTML Tag');

    $close = $xpath->query('//button[@command="close"][@commandfor="my-dialog-1"]')->item(0);

    expect($close)->toBeInstanceOf(DOMElement::class)
        ->and($close->getAttribute('type'))->toBe('button')
        ->and(trim($close->textContent))->toBe('Close');
});
