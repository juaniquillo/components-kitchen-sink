<?php

use Juaniquillo\BackendDesignSystem\Theme\BadgeVariant;

// Signal: flat status chips in the alert colours at a lighter whisper.
// One ink per variant, no border, and the dark fill is the alert's own.
return [
    BadgeVariant::Default->value => 'inline-flex items-center px-2 py-0.5 text-xs font-medium bg-[#f4f4f5] text-[#27272a] dark:bg-[#a1a1aa]',
    BadgeVariant::Success->value => 'inline-flex items-center px-2 py-0.5 text-xs font-medium bg-[#ecfdf5] text-[#064e3b] dark:bg-[#6ee7b7]',
    BadgeVariant::Info->value => 'inline-flex items-center px-2 py-0.5 text-xs font-medium bg-[#eff6ff] text-[#1e3a8a] dark:bg-[#93c5fd]',
    BadgeVariant::Warning->value => 'inline-flex items-center px-2 py-0.5 text-xs font-medium bg-[#fffbeb] text-[#433700] dark:bg-[#f5b454]',
    BadgeVariant::Danger->value => 'inline-flex items-center px-2 py-0.5 text-xs font-medium bg-[#fef2f2] text-[#7f1d1d] dark:bg-[#fca5a5]',
];
