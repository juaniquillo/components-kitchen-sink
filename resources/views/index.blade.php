<x-layouts.default page-title="Home">

    <div class="mx-auto max-w-6xl px-4 py-12">
        {{ $hero }}

        <div class="mt-24">{{ $taste }}</div>

        <div class="mt-24">{{ $counts }}</div>

        <div class="mt-24 grid scroll-mt-24 gap-4 md:grid-cols-2 lg:grid-cols-3" id="explore">
            @foreach ($explore as $card)
                {{ $card }}
            @endforeach
        </div>

        <div class="mx-auto mt-24 max-w-3xl">{{ $footer }}</div>
    </div>

</x-layouts.default>
