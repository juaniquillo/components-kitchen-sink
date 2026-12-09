<?php

// Signal: a hairline card with no filled title band, paired for light and
// dark. Corners come from the radius group. The container is a full-height
// column and the footer carries mt-auto, so cards sharing a row line their
// footers up; the body carries my-auto to centre itself in the slack.
return [
    'container' => 'border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900 flex h-full flex-col',
    'title' => 'border-b border-zinc-200 px-4 py-2 text-lg font-semibold text-zinc-900 dark:border-zinc-800 dark:text-zinc-100',
    'body' => 'my-auto px-4 py-3 text-sm text-zinc-600 dark:text-zinc-300',
    'footer' => 'mt-auto border-t border-zinc-200 px-4 py-2 dark:border-zinc-800',
];
