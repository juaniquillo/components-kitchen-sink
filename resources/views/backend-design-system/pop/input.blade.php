<?php

use Juaniquillo\BackendDesignSystem\Theme\Look;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Pop dual: an outlined field that pops blue on focus. Controls keep the
// chunky outline that the static surfaces give up.
return [
    Look::Default->value => 'w-full border-2 text-zinc-950 placeholder:text-zinc-500 focus:border-blue-600 dark:text-zinc-50 dark:placeholder:text-zinc-500 dark:focus:border-blue-300',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
];
