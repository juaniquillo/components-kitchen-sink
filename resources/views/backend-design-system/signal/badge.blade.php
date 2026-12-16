<?php

use Juaniquillo\BackendDesignSystem\Components\Badge;

// Signal: flat status chips in the alert colours at a lighter whisper.
// The default chip takes its fill and ink from the muted scale, so it
// stays neutral while the semantic chips keep their meaning.
return [
    Badge::DEFAULT => 'inline-flex items-center px-2 py-0.5 text-xs',
    Badge::SUCCESS => 'inline-flex items-center px-2 py-0.5 text-xs bg-[#ecfdf5] text-[#064e3b] dark:bg-[#6ee7b7]',
    Badge::INFO => 'inline-flex items-center px-2 py-0.5 text-xs bg-[#eff6ff] text-[#1e3a8a] dark:bg-[#93c5fd]',
    Badge::WARNING => 'inline-flex items-center px-2 py-0.5 text-xs bg-[#fffbeb] text-[#433700] dark:bg-[#f5b454]',
    Badge::DANGER => 'inline-flex items-center px-2 py-0.5 text-xs bg-[#fef2f2] text-[#7f1d1d] dark:bg-[#fca5a5]',
];
