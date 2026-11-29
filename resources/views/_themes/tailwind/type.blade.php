<?php

// Shared type voice, constant across designs: eyebrows label sections,
// leads open them, prices close them, and the billing toggle segments
// the choice. Usage resolves through the type group so no view or
// builder hardcodes the voice.
return [
    'eyebrow' => 'text-sm font-semibold uppercase tracking-widest opacity-70',
    'lead' => 'text-lg opacity-80',
    'price' => 'text-3xl font-bold tracking-tight',
    'figure' => 'font-[family-name:var(--font-display)] text-4xl font-bold tabular-nums tracking-tight',
    'wordmark' => 'font-[family-name:var(--font-display)] text-lg',
    'client' => 'inline-flex items-center gap-1 opacity-60',
    'client-meridian' => 'text-sky-600 font-bold uppercase tracking-[0.2em] dark:text-sky-400',
    'client-foundry' => 'text-amber-600 font-medium lowercase tracking-tight dark:text-amber-400',
    'client-northloop' => 'text-violet-600 font-bold tracking-normal dark:text-violet-400',
    'client-copperline' => 'text-rose-600 font-semibold uppercase tracking-[0.14em] dark:text-rose-400',
    'logo-meridian' => 'h-6 w-6 shrink-0 bg-current [mask:url(/logos/meridian.svg)_center/contain_no-repeat] [-webkit-mask:url(/logos/meridian.svg)_center/contain_no-repeat]',
    'logo-foundry' => 'h-6 w-6 shrink-0 bg-current [mask:url(/logos/foundry.svg)_center/contain_no-repeat] [-webkit-mask:url(/logos/foundry.svg)_center/contain_no-repeat]',
    'logo-northloop' => 'h-6 w-6 shrink-0 bg-current [mask:url(/logos/northloop.svg)_center/contain_no-repeat] [-webkit-mask:url(/logos/northloop.svg)_center/contain_no-repeat]',
    'logo-copperline' => 'h-6 w-6 shrink-0 bg-current [mask:url(/logos/copperline.svg)_center/contain_no-repeat] [-webkit-mask:url(/logos/copperline.svg)_center/contain_no-repeat]',
    'segmented' => 'inline-flex items-center gap-1 rounded-lg bg-black/5 p-1 dark:bg-white/10',
    'segment' => 'rounded-md px-3 py-1.5 text-sm font-semibold transition',
    'note' => 'text-sm opacity-70',
    'struck' => 'text-sm line-through opacity-60',
];
