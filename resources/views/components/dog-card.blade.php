@props(['dog'])

<div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl text-left hover:scale-105 transition-all duration-300">

    <img alt="dog-image" src="{{$dog->display_image}}" class="w-full h-60 object-cover overflow-hidden" />
    <div class="p-6  bg-gradient-to-tr from-zinc-800 via-zinc-900 via-80% to-primary">
        <h2 class="text-xl text-primary font-bold mb-2">{{ strtoupper($dog->name) }}</h2>
        <p class="text-gray-300 mb-4">Age: {{ $dog->age }}</p>
        <a href="{{ route('dogs.view',[ 'dog' => $dog->id]) }}" class="text-blue-200 hover:underline">
            Learn More
        </a>    </div>
</div>
