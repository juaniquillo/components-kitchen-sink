<?php

use Juaniquillo\BackendDesignSystem\Theme\Look;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Grove: controls on the raised surface, answering to the theme toggle.
return [
    Look::Default->value => 'border w-full min-h-24 dark:text-stone-100',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
];
