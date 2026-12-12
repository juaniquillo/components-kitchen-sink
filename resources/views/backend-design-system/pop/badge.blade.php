<?php

use Juaniquillo\BackendDesignSystem\Theme\BadgeVariant;

// Pop dual: tinted chips with a thin rule in the same hue, one step
// lighter than the ink. The default chip takes its fill and ink from the
// muted scale and keeps only the rule here.
return [
    BadgeVariant::Default->value => 'inline-flex items-center border border-blue-200 px-2.5 py-1 text-xs dark:border-blue-400/30',
    BadgeVariant::Success->value => 'inline-flex items-center border border-emerald-200 bg-emerald-100 px-2.5 py-1 text-xs text-emerald-950 dark:border-emerald-400/30 dark:bg-emerald-900/40 dark:text-emerald-100',
    BadgeVariant::Info->value => 'inline-flex items-center border border-sky-200 bg-sky-100 px-2.5 py-1 text-xs text-sky-950 dark:border-sky-400/30 dark:bg-sky-900/40 dark:text-sky-100',
    BadgeVariant::Warning->value => 'inline-flex items-center border border-amber-200 bg-amber-100 px-2.5 py-1 text-xs text-amber-950 dark:border-amber-400/30 dark:bg-amber-900/40 dark:text-amber-100',
    BadgeVariant::Danger->value => 'inline-flex items-center border border-rose-200 bg-rose-100 px-2.5 py-1 text-xs text-rose-950 dark:border-rose-400/30 dark:bg-rose-900/40 dark:text-rose-100',
];
