<?php

use Juaniquillo\BackendDesignSystem\Theme\State;

// Classic dual: underline tabs with a navy current, paired per mode.
return [
    'container' => 'border-b text-sm',
    'list' => 'flex flex-wrap gap-1',
    'item' => 'flex',
    'link' => 'border-b-2 border-transparent px-3 py-2 dark:border-transparent',
    State::Current->value => 'border-b-2 px-3 py-2',
];
