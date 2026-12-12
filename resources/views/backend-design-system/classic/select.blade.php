<?php

use Juaniquillo\BackendDesignSystem\Theme\Look;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Classic dual: white controls with a blue focus border, paired per mode.
return [
    Look::Default->value => 'w-full border text-slate-900 focus:border-blue-500 dark:text-slate-100 dark:focus:border-blue-400',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
];
