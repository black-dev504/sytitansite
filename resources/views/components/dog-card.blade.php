@props(['dog'])

<div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl   hover:scale-105 transition-all duration-300">

    <img alt="dog-image" src="{{$dog->display_image}}" class="w-full h-48 object-cover" />
    <div class="p-6  bg-gradient-to-tr from-zinc-800 via-zinc-900 via-80% to-primary">
        <h2 class="text-xl text-gray-300 font-semibold mb-2"><span >Name: </span> {{ $dog->name }}</h2>
        <p class="text-gray-600 mb-4">Age: {{ $dog->age }}</p>
        <a href="{{ route('dogs.view',[ 'dog' => $dog->id]) }}" class="text-primary hover:underline">
            Learn More
        </a>    </div>
</div>
