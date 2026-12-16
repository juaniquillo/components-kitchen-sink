<?php

use Juaniquillo\BackendDesignSystem\Components\Button;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Pop dual: candy buttons with a chunky ink outline. The scales own the
// fills and ink; this file keeps the outline widths and the danger look.
return [
    Button::DEFAULT => 'border-2',
    Button::PRIMARY => 'border-2 border-zinc-950 dark:border-blue-950',
    Button::SECONDARY => 'border-2 border-zinc-950 dark:border-blue-200/60',
    Button::DANGER => 'border-2 border-zinc-950 bg-rose-600 text-white hover:bg-rose-700 dark:border-rose-950 dark:bg-rose-400 dark:text-rose-950 dark:hover:bg-rose-300',
    Button::GHOST => '',
    'size.sm' => 'text-xs',
    'size.md' => 'text-sm',
    'size.lg' => 'text-base',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
    State::Loading->value => 'opacity-75 cursor-wait',
];
