<?php

use Juaniquillo\BackendDesignSystem\Theme\State;

// Signal dual: an underline tab list with the accent on the current tab,
// paired for both modes.
return [
    'container' => 'border-b text-sm',
    'list' => 'flex flex-wrap gap-2',
    'item' => 'flex',
    'link' => 'border-b-2 border-transparent px-3 py-2 dark:border-transparent',
    State::Current->value => 'border-b-2 px-3 py-2',
];
