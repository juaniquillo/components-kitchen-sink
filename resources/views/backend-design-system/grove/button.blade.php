<?php

use Juaniquillo\BackendDesignSystem\Theme\ButtonVariant;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Grove: forest-green primary, quiet chrome, answering to the theme toggle.
return [
    ButtonVariant::Default->value => 'bg-white text-stone-900 border border-stone-300 hover:bg-stone-100 dark:bg-stone-900 dark:text-stone-100 dark:border-stone-700 dark:hover:bg-stone-800',
    ButtonVariant::Primary->value => 'bg-emerald-950 text-white hover:bg-emerald-900 dark:bg-emerald-400 dark:text-emerald-950 dark:hover:bg-emerald-300',
    ButtonVariant::Secondary->value => 'bg-stone-200 text-black hover:bg-stone-300 dark:bg-stone-800 dark:text-stone-100 dark:hover:bg-stone-700',
    ButtonVariant::Danger->value => 'bg-red-700 text-white hover:bg-red-800 dark:bg-red-900 dark:text-white dark:hover:bg-red-800',
    ButtonVariant::Ghost->value => 'text-black hover:bg-stone-100 dark:text-stone-100 dark:hover:bg-stone-800',
    'size.sm' => 'px-2 py-1 text-xs',
    'size.md' => 'px-3 py-2 text-sm',
    'size.lg' => 'px-4 py-2 text-base',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
    State::Loading->value => 'opacity-75 cursor-wait',
];
