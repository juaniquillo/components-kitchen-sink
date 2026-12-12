<?php

use Juaniquillo\BackendDesignSystem\Theme\Look;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Soft dual: controls on the raised surface with an indigo focus border.
return [
    Look::Default->value => 'w-full border text-zinc-900 focus:border-indigo-500 dark:text-zinc-100 dark:focus:border-indigo-400',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
];
