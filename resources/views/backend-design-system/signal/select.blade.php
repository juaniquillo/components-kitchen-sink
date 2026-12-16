<?php

use Juaniquillo\BackendDesignSystem\Theme\Look;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Signal dual: the same 14px control as the input, paired for both modes.
return [
    Look::Default->value => 'w-full border text-sm focus:border-blue-500 dark:focus:border-blue-400',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
];
