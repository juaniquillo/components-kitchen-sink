<?php

use Juaniquillo\BackendDesignSystem\Theme\HeadingLevel;

// Classic dual: quiet ink headings with a real ladder, paired per mode.
// Display H1/H2 carry the page; H3/H4 title cards; H5/H6 are kickers.
return [
    HeadingLevel::H1->value => 'text-4xl font-bold tracking-tight text-slate-900 lg:text-5xl dark:text-slate-100',
    HeadingLevel::H2->value => 'text-2xl font-bold tracking-tight text-slate-900 lg:text-3xl dark:text-slate-100',
    HeadingLevel::H3->value => 'text-lg font-semibold text-slate-900 dark:text-slate-100',
    HeadingLevel::H4->value => 'text-base font-semibold text-slate-900 dark:text-slate-100',
    HeadingLevel::H5->value => 'text-sm font-semibold uppercase tracking-wider text-slate-900 dark:text-slate-100',
    HeadingLevel::H6->value => 'text-xs font-semibold uppercase tracking-wider text-slate-900 dark:text-slate-100',
];
