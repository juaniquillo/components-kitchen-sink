<?php

use Juaniquillo\BackendDesignSystem\Theme\Look;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Pop dual: an outlined select that pops blue on focus.
return [
    Look::Default->value => 'w-full border-2 text-zinc-950 focus:border-blue-600 dark:text-zinc-50 dark:focus:border-blue-300',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
];
