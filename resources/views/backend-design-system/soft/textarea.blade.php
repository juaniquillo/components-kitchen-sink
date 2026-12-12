<?php

use Juaniquillo\BackendDesignSystem\Theme\Look;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Soft dual: controls on the raised surface with an indigo focus border.
return [
    Look::Default->value => 'w-full min-h-24 border text-zinc-900 placeholder:text-zinc-400 focus:border-indigo-500 dark:text-zinc-100 dark:placeholder:text-zinc-500 dark:focus:border-indigo-400',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
];
