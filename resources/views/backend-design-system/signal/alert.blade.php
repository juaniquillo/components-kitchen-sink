<?php

use Juaniquillo\BackendDesignSystem\Components\Alert;

// Signal dual: a flat solid fill with dark ink in both modes. No border,
// no tint under a hairline; the colour alone carries the meaning.
return [
    Alert::INFO => 'bg-[#dbeafe] px-4 py-3 text-[#1e3a8a] dark:bg-[#93c5fd]',
    Alert::SUCCESS => 'bg-[#d1fae5] px-4 py-3 text-[#064e3b] dark:bg-[#6ee7b7]',
    Alert::WARNING => 'bg-[#ffe5bf] px-4 py-3 text-[#433700] dark:bg-[#f5b454]',
    Alert::DANGER => 'bg-[#fee2e2] px-4 py-3 text-[#7f1d1d] dark:bg-[#fca5a5]',
    'title' => '',
    'body' => 'text-sm',
];
