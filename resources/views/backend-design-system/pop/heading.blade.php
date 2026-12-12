<?php

use Juaniquillo\BackendDesignSystem\Theme\HeadingLevel;

// Pop dual: a display ladder. H1/H2 carry the page in the playful display
// face, H3/H4 title cards, H5/H6 are kickers in the strong ink.
return [
    HeadingLevel::H1->value => 'text-4xl tracking-tight lg:text-5xl',
    HeadingLevel::H2->value => 'text-2xl tracking-tight lg:text-3xl',
    HeadingLevel::H3->value => 'text-lg',
    HeadingLevel::H4->value => 'text-base',
    HeadingLevel::H5->value => 'text-sm uppercase tracking-wider',
    HeadingLevel::H6->value => 'text-xs uppercase tracking-wider',
];
