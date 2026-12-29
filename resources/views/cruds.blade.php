<x-layouts.default page-title="Cruds" :additional-assets="['resources/js/form-group.js']">
    
    <div>
        <h1 class="text-4xl font-bold text-center">Cruds</h1>

            
            <div class="mt-6 grid gap-3 md:grid-cols-2">
                @foreach ($cruds as $identifier => $crud)
                    <div id="{{ $identifier }}" class="flex flex-col">
                        <x-success-alert :identifier="$identifier" />

                        <x-box :group="$crud" class="flex-1" />
                    </div>
                @endforeach
            </div>

</x-layouts.default> 