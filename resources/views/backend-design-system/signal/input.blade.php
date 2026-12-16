<?php

use Juaniquillo\BackendDesignSystem\Theme\Look;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Signal dual: a 14px control with a blue focus border, paired for both modes.
return [
    Look::Default->value => 'w-full border text-sm placeholder:text-zinc-400 focus:border-blue-500 dark:placeholder:text-zinc-500 dark:focus:border-blue-400',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
];
