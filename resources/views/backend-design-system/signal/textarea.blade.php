<?php

use Juaniquillo\BackendDesignSystem\Theme\Look;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Signal dual: the same 14px control as the input, taller, paired for both modes.
return [
    Look::Default->value => 'w-full min-h-24 border text-sm text-zinc-900 placeholder:text-zinc-400 focus:border-blue-500 dark:text-zinc-100 dark:placeholder:text-zinc-500 dark:focus:border-blue-400',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
];
