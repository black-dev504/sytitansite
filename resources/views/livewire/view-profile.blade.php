@php use App\Enums\DogStatus; @endphp
<div>

    <div class="w-full flex items-center h-22 bg-dark">
        <img src="{{asset('assets/images/footerlogo.svg')}}" alt="logo" class=" mx-auto h-[24px] lg:h-[30px]">
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col md:flex-row gap-5">
            <div class="images flex flex-col lg:flex-row ">
                <div class="main-image lg:max-w-[500px] overflow-hidden h-[400px] lg:h-[500px] ">
                    <img src="{{$this->mainImage}}" alt="profile"
                         class="w-full h-full rounded-2xl shadow-md object-cover">
                </div>
                <div
                    class="side-images flex flex-row lg:flex-col gap-4 lg:ml-4 mt-4 lg:mt-0 h-[300px] lg:w-[150px] lg:h-[500px]">
                    @foreach($this->sideImages as $image)
                        <div wire:click="setMainImage('{{$image}}')"
                             class="cursor-pointer w-1/3 lg:w-full h-1/3 overflow-hidden rounded-2xl hover:scale-105 {{ $this->mainImage === $image? 'border-3 border-primary': ''}}">
                            <img src="{{$image}}" alt="profile"
                                 class="w-full h-full rounded-2xl shadow-md transition-all duration-200   "/>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Profile Details -->
            <div class="lg:ml-10">
                <h1 class="text-primary font-bold text-[40px]">{{$dog->name}}</h1>
                <div class="flex py-1 gap-6 items-center">
                    <span class="font-bold text-xl min-w-[120px]">Pedigree:</span>
                    <span class="break-words italic hover:underline text-blue-600 "><a target="_blank"
                                                                                       href="{{$dog->pedigree}}">Click Here</a></span>
                </div>
                <div class="flex py-1 gap-6 items-center">
                    <span class="font-bold text-xl min-w-[120px]">Gender:</span>
                    <span class="break-words text-gray-300 ">{{$dog->gender}}</span>
                </div>
                <div class="flex py-1 gap-6 items-center">
                    <span class="font-bold text-xl min-w-[120px]">Age:</span>
                    <span class="break-words text-gray-300 ">{{$dog->age}}</span>
                </div>
                <div class="flex py-1 gap-6 items-center">
                    <span class="font-bold text-xl min-w-[120px]">Color:</span>
                    <span class="break-words text-gray-300 ">{{$dog->color}}</span>
                </div>
                <div class="flex py-1 gap-6 items-center">
                    <span class="font-bold text-xl min-w-[120px]">Head Size:</span>
                    <span class="break-words text-gray-300 ">{{$dog->head_size}}</span>
                </div>
                <div class="flex py-1 gap-6 items-center">
                    <span class="font-bold text-xl min-w-[120px]">Height:</span>
                    <span class="break-words text-gray-300 ">{{$dog->height}}</span>
                </div>
                <div class="flex py-1 gap-6 items-center">
                    <span class="font-bold text-xl min-w-[120px]">Class:</span>
                    <span class="break-words text-gray-300 ">{{$dog->class}}</span>
                </div>
                <div class="flex py-1 gap-6 items-center">
                    <span class="font-bold text-xl min-w-[120px]">Status:</span>
                    <span class="break-words text-gray-300 ">{{$dog->sale_status->getStringValue()}}</span>
                </div>
                <div class="flex py-1 gap-6 items-center">
                    <span class="font-bold text-xl min-w-[120px]">Registries:</span>
                    <span
                        class="break-words text-gray-300 ">{{strtoupper(implode(', ', $dog->registries()->pluck('name')->toArray()))}}</span>
                </div>
            </div>
        </div>

        <!-- Description Section -->
        <div class="w-full max-w-2xl mt-10">
            <h2 class="text-2xl font-bold text-primary mb-4">About {{$dog->name}}</h2>
            <p class="text-gray-400 text-lg italic leading-relaxed">{{$dog->description ?: 'No description available'}}</p>
        </div>

        <!-- Similar Dogs -->
        <div class="mt-12 items-center text-center ">
            <h2 class="text-5xl text-primary font-semibold mb-6">SIMILAR BULLIES</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($similarDogs as $similarDog)
                    <x-dog-card :dog="$similarDog"/>
                @endforeach
            </div>
        </div>
    </div>
</div>
