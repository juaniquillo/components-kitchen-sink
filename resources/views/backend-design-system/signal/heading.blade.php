<?php

use Juaniquillo\BackendDesignSystem\Theme\HeadingLevel;

// Signal: a semibold ladder with tight display sizes, paired for both modes.
return [
    HeadingLevel::H1->value => 'text-4xl font-semibold tracking-tight text-zinc-900 lg:text-5xl dark:text-zinc-100',
    HeadingLevel::H2->value => 'text-2xl font-semibold tracking-tight text-zinc-900 lg:text-3xl dark:text-zinc-100',
    HeadingLevel::H3->value => 'text-lg font-semibold text-zinc-900 dark:text-zinc-100',
    HeadingLevel::H4->value => 'text-base font-semibold text-zinc-900 dark:text-zinc-100',
    HeadingLevel::H5->value => 'text-sm font-medium uppercase tracking-wider text-zinc-500 dark:text-zinc-400',
    HeadingLevel::H6->value => 'text-xs font-medium uppercase tracking-wider text-zinc-500 dark:text-zinc-400',
];
