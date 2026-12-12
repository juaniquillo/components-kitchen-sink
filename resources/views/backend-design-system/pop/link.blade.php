<?php

use Juaniquillo\BackendDesignSystem\Theme\Look;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Pop dual: thick-underlined blue links, paired for both modes.
return [
    Look::Default->value => 'text-blue-700 underline decoration-2 underline-offset-2 hover:text-blue-900 dark:text-blue-300 dark:hover:text-blue-200',
    State::Current->value => 'no-underline',
];
