<?php

// The kitchen sink's own paint, constant across designs: the tap mark
// follows the text colour, the lockup sets the row type, and the CTAs
// carry the amber palette into the home page. Acme keeps its teal;
// the two brands never meet. Usage resolves through the site group.
return [
    'lockup' => 'flex items-center gap-2',
    'mark' => 'inline-block h-6 w-6 shrink-0 bg-current [mask:url(/site/kitchen-sink.svg)_center/contain_no_repeat] [-webkit-mask:url(/site/kitchen-sink.svg)_center/contain_no-repeat]',
    'wordmark' => 'text-lg font-semibold tracking-tight',
    'cta' => 'inline-flex items-center justify-center rounded-lg bg-sink-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-sink-700 dark:bg-sink-500 dark:hover:bg-sink-400',
    'cta-secondary' => 'inline-flex items-center justify-center rounded-lg border border-sink-300 px-5 py-2.5 text-sm font-semibold text-sink-700 transition hover:bg-sink-50 dark:border-sink-700 dark:text-sink-300 dark:hover:bg-sink-950',
    'accent' => 'text-sink-600 dark:text-sink-400',
];
