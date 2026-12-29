@php
    /** @var \App\Showcase\Contracts\Group $group */
@endphp
@props([
    'group',
])
<div {{ $attributes->merge(['class' => 'component-box-bg '.$group->options()->box->getCSS()]) }}>
    <h2 class="component-box-h2">{{ $group->name() }}</h2>

    <div class="{{ $group->options()->container->getCSS() }}">
        @foreach ($group->items() as $item)
            {{ $item }}
        @endforeach
    </div>
</div>
