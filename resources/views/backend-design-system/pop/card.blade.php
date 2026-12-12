<?php

// Pop dual: a white card on the cool page. The heavy outline belongs to
// the controls, so the card keeps a quiet rule and lets the shadow scale
// do the lifting. The footer absorbs the slack so cards sharing a row
// line their footers up; the body centres through auto margins.
return [
    'container' => 'flex h-full flex-col overflow-hidden border',
    'title' => 'border-b px-4 py-2 text-lg text-zinc-950 dark:text-zinc-50',
    'body' => 'my-auto px-4 py-3 text-sm text-zinc-700 dark:text-zinc-300',
    'footer' => 'mt-auto border-t px-4 py-2',
];
