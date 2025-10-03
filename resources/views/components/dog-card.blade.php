@props([
    'image' => '',
    'name' => 'Dog Name',
    'age' => '2 years',
    ])

<div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">

    <img alt="dog-image" src="{{$image ?? 'https://via.placeholder.com/400x300?text=No+Image'}}" class="w-full h-48 object-cover" />
    <div class="p-6 bg-dark">
        <h2 class="text-xl text-gray-700 font-semibold mb-2">{{ $name }}</h2>
        <p class="text-gray-600 mb-4">{{ $age }}</p>
        <a href="" class="text-primary hover:underline">Learn More</a>
    </div>
</div>
