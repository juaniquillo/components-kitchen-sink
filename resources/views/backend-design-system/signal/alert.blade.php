<?php

use Juaniquillo\BackendDesignSystem\Theme\AlertVariant;

// Signal dual: a flat solid fill with dark ink in both modes. No border,
// no tint under a hairline; the colour alone carries the meaning.
return [
    AlertVariant::Info->value => 'bg-[#dbeafe] px-4 py-3 text-[#1e3a8a] dark:bg-[#93c5fd]',
    AlertVariant::Success->value => 'bg-[#d1fae5] px-4 py-3 text-[#064e3b] dark:bg-[#6ee7b7]',
    AlertVariant::Warning->value => 'bg-[#ffe5bf] px-4 py-3 text-[#433700] dark:bg-[#f5b454]',
    AlertVariant::Danger->value => 'bg-[#fee2e2] px-4 py-3 text-[#7f1d1d] dark:bg-[#fca5a5]',
    'title' => 'font-semibold',
    'body' => 'text-sm',
];
