<?php

// Acme Studio brand paint, constant across designs: the mark follows the
// text colour, the lockup sets the row type, and wash/accent/cta carry
// the brand palette into pages. Usage resolves through the brand group
// so no view or builder hardcodes a brand class.
return [
    'lockup' => 'flex items-center gap-2',
    'mark' => 'inline-block h-6 w-6 shrink-0 bg-current [mask:url(/brand/acme-mark.svg)_center/contain_no-repeat] [-webkit-mask:url(/brand/acme-mark.svg)_center/contain_no-repeat]',
    'wordmark' => 'text-lg font-semibold tracking-tight',
    'icon' => 'text-brand-600 dark:text-brand-300',
    'wash' => 'bg-linear-to-b from-brand-100/70 via-transparent px-4 py-16 dark:from-brand-950/50',
    'accent' => 'text-brand-700 dark:text-brand-300',
    'cta' => 'inline-flex items-center justify-center rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 dark:bg-brand-500 dark:hover:bg-brand-400',
    'cta-secondary' => 'inline-flex items-center justify-center rounded-lg border border-brand-300 px-5 py-2.5 text-sm font-semibold text-brand-700 transition hover:bg-brand-50 dark:border-brand-700 dark:text-brand-300 dark:hover:bg-brand-950',
];
