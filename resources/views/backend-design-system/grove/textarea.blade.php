<?php

use Juaniquillo\BackendDesignSystem\Theme\Look;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Grove: answering to the theme toggle.
return [
    Look::Default->value => 'border border-stone-400 bg-white px-3 py-2 w-full min-h-24 dark:border-stone-600 dark:bg-stone-900 dark:text-stone-100',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
];
