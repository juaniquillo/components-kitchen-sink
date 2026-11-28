<?php

// Shared type voice, constant across designs: eyebrows label sections,
// leads open them, prices close them, and the billing toggle segments
// the choice. Usage resolves through the type group so no view or
// builder hardcodes the voice.
return [
    'eyebrow' => 'text-sm font-semibold uppercase tracking-widest opacity-70',
    'lead' => 'text-lg opacity-80',
    'price' => 'text-3xl font-bold tracking-tight',
    'segmented' => 'inline-flex items-center gap-1 rounded-lg bg-black/5 p-1 dark:bg-white/10',
    'segment' => 'rounded-md px-3 py-1.5 text-sm font-semibold transition',
    'note' => 'text-sm opacity-70',
    'struck' => 'text-sm line-through opacity-60',
];
