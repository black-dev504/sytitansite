@props(['title'=>'', 'image'=> ''])
<div>
    <div class="relative h-66 w-full flex items-center justify-center overflow-hidden">
        <img
            src="{{ asset($image) }}"
            alt="Studs Banner"
            class="absolute top-0 left-0 w-full h-full object-cover z-0"
        />
        <h1 class="text-5xl relative text-primary font-semibold text-center py-12">
            {{$title}}
        </h1>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            {{$slot}}
        </div>
    </div>
</div>
