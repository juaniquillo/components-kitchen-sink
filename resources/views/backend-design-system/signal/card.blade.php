<?php

// Signal: a hairline card with no filled title band, paired for light and
// dark. Corners come from the radius group. The container is a full-height
// column and the footer carries mt-auto, so cards sharing a row line their
// footers up; the body carries my-auto to centre itself in the slack.
return [
    'container' => 'border flex h-full flex-col',
    'title' => 'border-b px-4 py-2 text-lg text-zinc-900 dark:text-zinc-100',
    'body' => 'my-auto px-4 py-3 text-sm text-zinc-600 dark:text-zinc-300',
    'footer' => 'mt-auto border-t px-4 py-2',
];
