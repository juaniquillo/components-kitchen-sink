<?php

use Juaniquillo\BackendDesignSystem\Theme\HeadingLevel;

// Signal: a semibold ladder with tight display sizes, paired for both modes.
return [
    HeadingLevel::H1->value => 'text-4xl tracking-tight lg:text-5xl',
    HeadingLevel::H2->value => 'text-2xl tracking-tight lg:text-3xl',
    HeadingLevel::H3->value => 'text-lg',
    HeadingLevel::H4->value => 'text-base',
    HeadingLevel::H5->value => 'text-sm uppercase tracking-wider',
    HeadingLevel::H6->value => 'text-xs uppercase tracking-wider',
];
