<?php

declare(strict_types=1);

use App\Components\Groups\Flux\FluxUIFileInputs;

it('stacks its inputs in a column', function () {
    expect((new FluxUIFileInputs)->options()->container->flexColumn)->toBeTrue();
});

it('renders every input example with its type, name and labels', function () {
    $variants = [
        'textInput' => ['data-flux-input', 'type="text"', 'placeholder="Enter your name"'],
        'emailInput' => ['data-flux-input', 'type="email"', 'placeholder="you@example.com"'],
        'passwordInput' => ['data-flux-input', 'type="password"', 'placeholder="Enter password"'],
        'numberInput' => ['data-flux-input', 'type="number"'],
        'fileInput' => ['data-flux-input', 'name="avatar"'],
        'fileInputMultiple' => ['data-flux-input', 'name="documents"', 'multiple'],
        'selectInput' => ['Admin', 'Editor', 'Viewer', 'value="admin"', 'value="editor"', 'value="viewer"'],
        'checkboxInput' => ['data-flux-checkbox', 'Accept terms and conditions'],
        'radioInput' => ['data-flux-radio', 'Option A'],
        'textareaInput' => ['data-flux-textarea', 'Write your message here...'],
    ];

    foreach ($variants as $variant => $expected) {
        $html = (string) $this->blade('{{ $input }}', ['input' => FluxUIFileInputs::{$variant}()]);

        foreach ($expected as $fragment) {
            expect($html)->toContain($fragment);
        }
    }

    foreach ((new FluxUIFileInputs)->items() as $input) {
        expect((string) $this->blade('{{ $input }}', ['input' => $input]))->toContain('data-flux-');
    }
});
