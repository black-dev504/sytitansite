@php use App\Enums\DogStatus; @endphp
<div>

    <div class="w-full flex items-center h-22 bg-dark">
        <img src="{{asset('assets/images/footerlogo.svg')}}" alt="logo" class=" mx-auto h-[24px] lg:h-[30px]">
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col md:flex-row gap-5">
            <div class="images flex flex-col lg:flex-row ">
                <div class="main-image w-full md:w-[500px] overflow-hidden h-[400px] lg:h-[500px] ">
                    <img src="{{$this->mainImage}}" alt="profile"
                         class="w-full h-full rounded-2xl shadow-md object-cover">
                </div>


                <div class="side-images flex flex-row lg:flex-col gap-4 lg:ml-4 mt-4 lg:mt-0 lg:max-h-[500px]">
                    @foreach($this->sideImages as $image)
                        <div wire:click="setMainImage('{{ $image }}')"
                             class="cursor-pointer flex-shrink-0 w-24 h-24 lg:w-full lg:h-32 overflow-hidden rounded-2xl hover:scale-105 transition-transform duration-200
             {{ $this->mainImage === $image ? 'ring-4 ring-primary' : '' }}">
                            <img src="{{ $image }}"
                                 alt="profile"
                                 class="w-full h-full rounded-2xl object-cover shadow-md"/>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Profile Details -->
            <div class="lg:ml-10">
                <h1 class="text-primary font-bold text-[40px]">{{strtoupper($dog->name)}}</h1>
                <x-list-detail title="Pedigree" :link="$dog->pedigree" />
                <x-list-detail title="Gender" :value="$dog->gender" />
                <x-list-detail title="Age" :value="$dog->age" />
                <x-list-detail title="Color" :value="$dog->color" />
                <x-list-detail title="Head Size" :value="$dog->head_size" />
                <x-list-detail title="Height" :value="$dog->height" />
                <x-list-detail title="Class" :value="$dog->class" />
                <x-list-detail title="Status" :value="$dog->sale_status->getStringValue()" />
                <x-list-detail title="Registries" :value="strtoupper(implode(', ', $dog->registries()->pluck('name')->toArray()))" />
            </div>
        </div>

        <!-- Description Section -->
        <div class="w-full max-w-2xl mt-10">
            <h2 class="text-2xl font-bold text-primary mb-4">About {{$dog->name}}</h2>
            <p class="text-gray-400 text-base lg:text-lg italic leading-relaxed">{{$dog->description ?: 'No description available'}}</p>
        </div>

        <!-- Similar Dogs -->
        <div class="mt-12 items-center text-center ">
            <h2 class="text-3xl lg:text-5xl text-primary font-semibold mb-6">SIMILAR BULLIES</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach($similarDogs as $similarDog)
                    <x-dog-card :dog="$similarDog"/>
                @endforeach
            </div>
        </div>
    </div>
</div>
