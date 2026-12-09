<?php

use Juaniquillo\BackendDesignSystem\Theme\State;

// Signal dual: an underline tab list with the accent on the current tab,
// paired for both modes.
return [
    'container' => 'border-b border-zinc-200 text-sm dark:border-zinc-800',
    'list' => 'flex flex-wrap gap-2',
    'item' => 'flex',
    'link' => 'border-b-2 border-transparent px-3 py-2 text-zinc-600 hover:border-zinc-300 hover:text-zinc-900 dark:text-zinc-400 dark:hover:border-zinc-700 dark:hover:text-zinc-100',
    State::Current->value => 'border-b-2 border-blue-600 px-3 py-2 font-medium text-blue-700 dark:border-blue-400 dark:text-blue-300',
];
