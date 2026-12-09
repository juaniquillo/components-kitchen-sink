@php
    // The design may bring its own families; every other page keeps the
    // default pair. The canvas and the gallery pass their design in.
    $designKey = $design->key ?? null;
@endphp
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
<link href="https://fonts.bunny.net/css?family=sora:500,600,700" rel="stylesheet" />
@foreach (\App\DesignSystem\DesignFonts::links($designKey) as $fontLink)
<link href="{{ $fontLink }}" rel="stylesheet" />
@endforeach
