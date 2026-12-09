<x-layouts.canvas
    page-title="Acme Studio · Design System"
    :replace-assets="['resources/css/design-system.css', 'resources/js/app.ts']"
    :body-class="$bodyClass"
    :design="$design"
>

    <x-example-header :design="$design" :designs="$designs" route="design-system.landing" />

    {{ $hero }}

    <div class="mx-auto max-w-4xl px-4 py-12">
        <div class="mx-auto max-w-4xl">{{ $preview }}</div>

        <div class="mx-auto mt-24 max-w-3xl">{{ $proof }}</div>

        <div class="mt-24">{{ $features }}</div>

        <div class="mt-24">{{ $pricing }}</div>

        <div class="mx-auto mt-24 max-w-3xl">{{ $faq }}</div>

        <div class="mx-auto mt-24 max-w-xl scroll-mt-24" id="newsletter">
            @if ($flash)
                <div class="mb-4">{{ $flash }}</div>
            @endif

            {{ $newsletter }}
        </div>

        <div class="mx-auto mt-24 max-w-3xl">{{ $footer }}</div>
    </div>

</x-layouts.canvas>
