<?php

use Juaniquillo\BackendDesignSystem\Theme\Look;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Grove: forest-green links with a current state, answering to the theme toggle.
return [
    Look::Default->value => 'text-emerald-800 underline underline-offset-2 hover:text-emerald-950 dark:text-emerald-300 dark:hover:text-emerald-200',
    State::Current->value => 'font-semibold text-stone-900 no-underline dark:text-stone-100',
];
