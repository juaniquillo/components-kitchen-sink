<?php

// Soft dual: a quiet card that lifts off the page, paired for light and dark.
// The container is a full-height column and the footer carries mt-auto,
// so cards sharing a grid row line their footers up with the tallest.
// The body carries my-auto, which centres it in the leftover space
// without touching its internal layout: auto margins on a flex item,
// not display:flex, so tables and forms inside are unaffected.
return [
    'container' => 'flex h-full flex-col overflow-hidden border',
    'title' => 'border-b px-4 py-2 text-lg text-zinc-900 dark:text-zinc-100',
    'body' => 'my-auto px-4 py-3 text-sm text-zinc-600 dark:text-zinc-400',
    'footer' => 'mt-auto border-t px-4 py-2',
];
