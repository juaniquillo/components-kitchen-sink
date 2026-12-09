<?php

use Juaniquillo\BackendDesignSystem\Theme\State;

// Grove: navigation tabs, answering to the theme toggle.
return [
    'container' => 'border-b border-stone-300 text-sm dark:border-stone-700',
    'list' => 'flex flex-wrap gap-2',
    'item' => 'flex',
    'link' => 'border-b-2 border-transparent px-3 py-2 text-stone-600 hover:border-stone-300 hover:text-stone-900 dark:text-stone-400 dark:hover:border-stone-700 dark:hover:text-stone-100',
    State::Current->value => 'border-b-2 border-emerald-950 px-3 py-2 font-medium text-emerald-950 dark:border-emerald-400 dark:text-emerald-200',
];
