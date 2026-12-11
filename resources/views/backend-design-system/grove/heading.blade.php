<?php

use Juaniquillo\BackendDesignSystem\Theme\HeadingLevel;

// Grove: page heading ladder, answering to the theme toggle.
return [
    HeadingLevel::H1->value => 'text-4xl tracking-tight lg:text-5xl text-stone-900 dark:text-stone-100',
    HeadingLevel::H2->value => 'text-2xl tracking-tight lg:text-3xl text-stone-900 dark:text-stone-100',
    HeadingLevel::H3->value => 'text-lg text-stone-900 dark:text-stone-100',
    HeadingLevel::H4->value => 'text-base text-stone-900 dark:text-stone-100',
    HeadingLevel::H5->value => 'text-sm uppercase tracking-wider text-stone-900 dark:text-stone-100',
    HeadingLevel::H6->value => 'text-xs uppercase tracking-wider text-stone-900 dark:text-stone-100',
];
