<?php

use Juaniquillo\BackendDesignSystem\Theme\ButtonVariant;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Signal dual: the scales own the neutral buttons; this file keeps danger
// and the text sizes.
return [
    ButtonVariant::Default->value => 'border',
    ButtonVariant::Primary->value => '',
    ButtonVariant::Secondary->value => '',
    ButtonVariant::Danger->value => 'bg-red-600 text-white hover:bg-red-700 dark:bg-red-500 dark:text-white dark:hover:bg-red-400',
    ButtonVariant::Ghost->value => '',
    'size.sm' => 'text-xs',
    'size.md' => 'text-sm',
    'size.lg' => 'text-base',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
    State::Loading->value => 'opacity-75 cursor-wait',
];
