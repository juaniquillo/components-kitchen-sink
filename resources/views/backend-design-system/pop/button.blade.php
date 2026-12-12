<?php

use Juaniquillo\BackendDesignSystem\Theme\ButtonVariant;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Pop dual: candy buttons with a chunky ink outline. The scales own the
// fills and ink; this file keeps the outline widths and the danger look.
return [
    ButtonVariant::Default->value => 'border-2',
    ButtonVariant::Primary->value => 'border-2 border-zinc-950 dark:border-blue-950',
    ButtonVariant::Secondary->value => 'border-2 border-zinc-950 dark:border-blue-200/60',
    ButtonVariant::Danger->value => 'border-2 border-zinc-950 bg-rose-600 text-white hover:bg-rose-700 dark:border-rose-950 dark:bg-rose-400 dark:text-rose-950 dark:hover:bg-rose-300',
    ButtonVariant::Ghost->value => '',
    'size.sm' => 'text-xs',
    'size.md' => 'text-sm',
    'size.lg' => 'text-base',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
    State::Loading->value => 'opacity-75 cursor-wait',
];
