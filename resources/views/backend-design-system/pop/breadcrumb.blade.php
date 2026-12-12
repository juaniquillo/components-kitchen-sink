<?php

use Juaniquillo\BackendDesignSystem\Theme\State;

// Pop dual: a blue trail that settles into ink on the current page.
return [
    'container' => 'text-sm',
    'list' => 'flex flex-wrap items-center',
    'item' => 'flex items-center',
    'link' => 'text-blue-700 hover:text-blue-900 dark:text-blue-300 dark:hover:text-blue-200',
    State::Current->value => '',
    'separator' => 'mx-2',
];
