<?php

use Juaniquillo\BackendDesignSystem\Theme\HeadingLevel;

// Base dual: heading scale with a real ladder, answering to the theme toggle.
// Display H1/H2 carry the page; H3/H4 title cards; H5/H6 are kickers.
return [
    HeadingLevel::H1->value => 'text-4xl tracking-tight text-zinc-900 lg:text-5xl dark:text-zinc-100',
    HeadingLevel::H2->value => 'text-2xl tracking-tight text-zinc-900 lg:text-3xl dark:text-zinc-100',
    HeadingLevel::H3->value => 'text-lg text-zinc-900 dark:text-zinc-100',
    HeadingLevel::H4->value => 'text-base text-zinc-900 dark:text-zinc-100',
    HeadingLevel::H5->value => 'text-sm uppercase tracking-wider text-zinc-900 dark:text-zinc-100',
    HeadingLevel::H6->value => 'text-xs uppercase tracking-wider text-zinc-900 dark:text-zinc-100',
];
