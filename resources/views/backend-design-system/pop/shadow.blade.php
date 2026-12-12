<?php

// Pop dual: the sticker lift is a light-mode signature. Cards get a small
// offset and the dialog a dramatic one; after dark the same steps fall
// back to soft shadows, so nothing glows against the night page.
return [
    'none' => 'shadow-none',
    'sm' => 'shadow-[2px_2px_0_0_#18181b] dark:shadow-sm',
    'md' => 'shadow-[4px_4px_0_0_#18181b] dark:shadow-md',
    'lg' => 'shadow-[8px_8px_0_0_#18181b] dark:shadow-lg',
    'xl' => 'shadow-[12px_12px_0_0_#18181b] dark:shadow-xl',
];
