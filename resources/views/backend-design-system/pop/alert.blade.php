<?php

use Juaniquillo\BackendDesignSystem\Theme\AlertVariant;

// Pop dual: a soft tinted alert. Colour carries the meaning and the rule
// stays thin, so a page of notices never turns into a wall of outlines.
return [
    AlertVariant::Info->value => 'border border-sky-200 bg-sky-50 text-sky-950 dark:border-sky-400/40 dark:bg-sky-400/15 dark:text-sky-100 px-4 py-3',
    AlertVariant::Success->value => 'border border-emerald-200 bg-emerald-50 text-emerald-950 dark:border-emerald-400/40 dark:bg-emerald-400/15 dark:text-emerald-100 px-4 py-3',
    AlertVariant::Warning->value => 'border border-amber-200 bg-amber-50 text-amber-950 dark:border-amber-400/40 dark:bg-amber-400/15 dark:text-amber-100 px-4 py-3',
    AlertVariant::Danger->value => 'border border-rose-200 bg-rose-50 text-rose-950 dark:border-rose-400/40 dark:bg-rose-400/15 dark:text-rose-100 px-4 py-3',
    'title' => '',
    'body' => 'text-sm',
];
