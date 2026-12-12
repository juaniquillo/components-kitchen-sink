<?php

use Juaniquillo\BackendDesignSystem\Theme\BadgeVariant;

// Grove: chips with padded edges. The default chip takes its fill and ink
// from the muted scale.
return [
    BadgeVariant::Default->value => 'inline-flex items-center px-2.5 py-1 text-xs',
    BadgeVariant::Success->value => 'inline-flex items-center px-2.5 py-1 text-xs bg-green-100 text-green-900 dark:bg-green-950 dark:text-green-200',
    BadgeVariant::Info->value => 'inline-flex items-center px-2.5 py-1 text-xs bg-blue-100 text-blue-900 dark:bg-blue-950 dark:text-blue-200',
    BadgeVariant::Warning->value => 'inline-flex items-center px-2.5 py-1 text-xs bg-yellow-100 text-yellow-900 dark:bg-yellow-950 dark:text-yellow-200',
    BadgeVariant::Danger->value => 'inline-flex items-center px-2.5 py-1 text-xs bg-red-100 text-red-900 dark:bg-red-950 dark:text-red-200',
];
