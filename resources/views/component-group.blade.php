@php
    $pageTitle = "{$name} - Components";
@endphp
<x-layouts.default :page-title="$pageTitle" :replace-assets="$assets">
    
    <div>
        
        <h1 class="text-4xl font-bold text-center no-margin">{{ $name }}</h1>

        <nav aria-label="Component groups">
            {{ $links }}
        </nav>

        <div class="component-container mt-sm">
            @foreach ($groups as $group)
                <x-box :group="$group" />
            @endforeach
        </div>

    </div>

</x-layouts.default>        