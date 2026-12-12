<?php

use Juaniquillo\BackendDesignSystem\Theme\HeadingLevel;

// Classic dual: quiet ink headings with a real ladder, paired per mode.
// Display H1/H2 carry the page; H3/H4 title cards; H5/H6 are kickers.
return [
    HeadingLevel::H1->value => 'text-4xl tracking-tight lg:text-5xl',
    HeadingLevel::H2->value => 'text-2xl tracking-tight lg:text-3xl',
    HeadingLevel::H3->value => 'text-lg',
    HeadingLevel::H4->value => 'text-base',
    HeadingLevel::H5->value => 'text-sm uppercase tracking-wider',
    HeadingLevel::H6->value => 'text-xs uppercase tracking-wider',
];
