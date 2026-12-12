<?php

use Juaniquillo\BackendDesignSystem\Theme\State;

// Grove: navigation tabs, answering to the theme toggle.
return [
    'container' => 'border-b text-sm',
    'list' => 'flex flex-wrap gap-2',
    'item' => 'flex',
    'link' => 'border-b-2 border-transparent px-3 py-2 dark:border-transparent',
    State::Current->value => 'border-b-2 px-3 py-2',
];
