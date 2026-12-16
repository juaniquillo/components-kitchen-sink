<?php

use Juaniquillo\BackendDesignSystem\Components\Badge;

// Grove: chips with padded edges. The default chip takes its fill and ink
// from the muted scale.
return [
    Badge::DEFAULT => 'inline-flex items-center px-2.5 py-1 text-xs',
    Badge::SUCCESS => 'inline-flex items-center px-2.5 py-1 text-xs bg-green-100 text-green-900 dark:bg-green-950 dark:text-green-200',
    Badge::INFO => 'inline-flex items-center px-2.5 py-1 text-xs bg-blue-100 text-blue-900 dark:bg-blue-950 dark:text-blue-200',
    Badge::WARNING => 'inline-flex items-center px-2.5 py-1 text-xs bg-yellow-100 text-yellow-900 dark:bg-yellow-950 dark:text-yellow-200',
    Badge::DANGER => 'inline-flex items-center px-2.5 py-1 text-xs bg-red-100 text-red-900 dark:bg-red-950 dark:text-red-200',
];
