<?php

use Juaniquillo\BackendDesignSystem\Theme\ButtonVariant;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Grove: the scales own the neutral buttons; this file keeps danger and
// the text sizes.
return [
    ButtonVariant::Default->value => 'border',
    ButtonVariant::Primary->value => '',
    ButtonVariant::Secondary->value => '',
    ButtonVariant::Danger->value => 'bg-red-700 text-white hover:bg-red-800 dark:bg-red-900 dark:text-white dark:hover:bg-red-800',
    ButtonVariant::Ghost->value => '',
    'size.sm' => 'text-xs',
    'size.md' => 'text-sm',
    'size.lg' => 'text-base',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
    State::Loading->value => 'opacity-75 cursor-wait',
];
