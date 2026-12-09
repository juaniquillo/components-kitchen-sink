<?php

use Juaniquillo\BackendDesignSystem\Theme\ButtonVariant;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Signal dual: blue accent for actions, paired for light and dark.
return [
    ButtonVariant::Default->value => 'border border-zinc-300 bg-white text-zinc-800 hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100 dark:hover:bg-zinc-800',
    ButtonVariant::Primary->value => 'bg-blue-600 text-white hover:bg-blue-700 dark:bg-blue-500 dark:text-white dark:hover:bg-blue-400',
    ButtonVariant::Secondary->value => 'bg-blue-50 text-blue-700 hover:bg-blue-100 dark:bg-blue-950 dark:text-blue-200 dark:hover:bg-blue-900',
    ButtonVariant::Danger->value => 'bg-red-600 text-white hover:bg-red-700 dark:bg-red-500 dark:text-white dark:hover:bg-red-400',
    ButtonVariant::Ghost->value => 'text-blue-700 hover:bg-blue-50 dark:text-blue-300 dark:hover:bg-blue-950',
    'size.sm' => 'px-2 py-1 text-xs',
    'size.md' => 'px-3 py-2 text-sm',
    'size.lg' => 'px-4 py-2 text-base',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
    State::Loading->value => 'opacity-75 cursor-wait',
];
