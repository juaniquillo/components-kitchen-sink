<?php

// Signal: one KPI figure with tabular digits so changing values hold their
// place. Emerald up and red down carry the delta, paired for both modes.
return [
    'container' => 'flex flex-col-reverse gap-1',
    'head' => 'flex items-baseline gap-2',
    'value' => 'text-2xl font-semibold tabular-nums text-zinc-900 dark:text-zinc-100',
    'value-sm' => 'text-xl font-semibold tabular-nums text-zinc-900 dark:text-zinc-100',
    'value-lg' => 'text-3xl font-semibold tabular-nums text-zinc-900 dark:text-zinc-100',
    'label' => 'text-sm font-medium text-zinc-600 dark:text-zinc-400',
    'delta' => 'inline-flex items-center gap-1 text-sm font-semibold tabular-nums',
    'delta-up' => 'text-emerald-700 dark:text-emerald-400',
    'delta-down' => 'text-red-700 dark:text-red-400',
    'delta-flat' => 'text-zinc-600 dark:text-zinc-400',
    'screen-reader' => 'sr-only',
];
