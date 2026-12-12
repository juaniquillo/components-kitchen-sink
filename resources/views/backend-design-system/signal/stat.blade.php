<?php

// Signal: one KPI figure with tabular digits so changing values hold their
// place. Emerald up and red down carry the delta, paired for both modes.
return [
    'container' => 'flex flex-col-reverse gap-1',
    'head' => 'flex items-baseline gap-2',
    'value' => 'text-2xl tabular-nums',
    'value-sm' => 'text-xl tabular-nums',
    'value-lg' => 'text-3xl tabular-nums',
    'label' => 'text-sm',
    'delta' => 'inline-flex items-center gap-1 text-sm tabular-nums',
    'delta-up' => 'text-emerald-700 dark:text-emerald-400',
    'delta-down' => 'text-red-700 dark:text-red-400',
    'delta-flat' => '',
    'screen-reader' => 'sr-only',
];
