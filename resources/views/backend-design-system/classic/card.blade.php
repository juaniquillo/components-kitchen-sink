<?php

// Classic dual: hairline card with a sub-panel header, paired per mode.
// The container is a full-height column and the footer carries mt-auto,
// so cards sharing a grid row line their footers up with the tallest.
// The body carries my-auto, which centres it in the leftover space
// without touching its internal layout: auto margins on a flex item,
// not display:flex, so tables and forms inside are unaffected.
return [
    'container' => 'flex h-full flex-col border',
    'title' => 'border-b bg-slate-50 px-4 py-2 text-lg text-slate-900 dark:bg-slate-700/60 dark:text-slate-100',
    'body' => 'my-auto px-4 py-3 text-sm text-slate-700 dark:text-slate-300',
    'footer' => 'mt-auto border-t bg-slate-50 px-4 py-2 dark:bg-slate-700/60',
];
