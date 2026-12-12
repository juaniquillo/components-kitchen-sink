<?php

use Juaniquillo\BackendDesignSystem\Theme\ButtonVariant;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Classic dual: the surface, ink and line scales own the neutral buttons;
// this file keeps the danger look and the text sizes.
return [
    ButtonVariant::Default->value => 'border hover:border-slate-400 hover:text-slate-900 dark:hover:border-slate-600 dark:hover:text-slate-100',
    ButtonVariant::Primary->value => '',
    ButtonVariant::Secondary->value => '',
    ButtonVariant::Danger->value => 'bg-red-600 text-white hover:bg-red-700 dark:bg-red-600 dark:text-white dark:hover:bg-red-500',
    ButtonVariant::Ghost->value => '',
    'size.sm' => 'text-xs',
    'size.md' => 'text-sm',
    'size.lg' => 'text-base',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
    State::Loading->value => 'opacity-75 cursor-wait',
];
