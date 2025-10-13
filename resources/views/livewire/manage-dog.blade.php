@php use App\Enums\DogStatus; @endphp
<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl overscroll-y-contain" x-data="{activeTab: 'images'}">
    <div class="flex flex-col rounded-2xl w-full  h-fit items-center">
        <div class="mb-4 flex flex-row-reverse w-full">
            @if($this->dog->status === DogStatus::ACTIVE)
                <button wire:click="updateDogStatus({{DogStatus::SUSPENDED}})" class=" cursor-pointer px-4 py-2 rounded-xl bg-red-500 text-white  transition-colors duration-200">
                    <div class="flex items-center gap-2">
                        <x-icons.suspend/>
                        Suspend
                    </div>
                </button>
            @else
                <button wire:click="updateDogStatus({{DogStatus::ACTIVE}})" class=" cursor-pointer px-4 py-2 rounded-xl bg-green-400 text-white  transition-colors duration-200">
                    <div class="flex items-center gap-2">
                        <x-icons.suspend/>
                        Activate
                    </div>
                </button>
            @endif
        </div>
        <div
            class="w-full h-88 rounded-2xl bg-[url('../../public/assets/images/edit-banner.svg')] bg-cover bg-center bg-no-repeat">
        </div>
        <div class="flex flex-col gap-4 items-center">
            <div class="w-48 h-48 border-4 bg-white border-primary rounded-full overflow-hidden -mt-24 ">
                <img src="{{$this->dog->display_image}}" alt="" class=" h-full object-cover overflow-hidden"/>
            </div>
            <div class="items-center flex flex-col">
                <h1 class="font-medium text-2xl text-primary">{{strtoupper($this->dog->name)}}</h1>
                <span
                    class="text-[#475467] text-sm dark:text-accent-content">{{strtoupper($this->dog->serial_no)}}</span>
            </div>

            <div class="w-full flex flex-wrap items-center justify-center gap-4 mt-5">
                <button class="flex items-center gap-2 px-4 py-2 rounded-2xl transition-colors duration-200 "
                        :class="activeTab === 'images'? 'bg-primary text-white': 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                        @click="activeTab = 'images'; $wire.set('editing', false)">
                    Images
                </button>

                <button class="flex items-center gap-2 px-4 py-2 rounded-2xl transition-colors duration-200"
                        :class="activeTab === 'basic_info'? 'bg-primary text-white': 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                        @click="activeTab = 'basic_info';  $wire.set('editing', false)">
                    Basic Information
                </button>

                <button class="flex items-center gap-2 px-4 py-2 rounded-2xl transition-colors duration-200 "
                        :class="activeTab === 'additional_info'? 'bg-primary text-white': 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                        @click="activeTab = 'additional_info'; $wire.set('editing', false)">
                    Additional Information
                </button>
            </div>

        </div>

    </div>
    <div x-show="activeTab === 'images'" class="flex flex-col">
        <x-tabs.images :editing="$this->editing"/>
    </div>

    <div x-show="activeTab === 'basic_info'" class="flex flex-col">
        <x-tabs.basic_info :dog="$this->dog" :editing="$this->editing"/>
    </div>

    <div x-show="activeTab === 'additional_info'" class="flex flex-col">
        <x-tabs.additional_info :dog="$this->dog" :editing="$this->editing" :tags="$tags" :registries="$registries"/>
    </div>

</div>
