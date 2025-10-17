@props([
    'id' => uniqid('upload_'),
    'preview' => '',
    'model' => '',
    'label' => '',
    'editing' => false,

    ])

<div class="w-full">
    <label class="block text-sm font-medium text-gray-700 dark:text-zinc-400 mb-1">
        {{ $label }}
    </label>
    @if( $editing )
        <div>
        <label for="{{ $id }}" class="flex flex-col items-center justify-center w-full h-48 border py-1 dark:border-white/10 rounded-2xl cursor-pointer dark:hover:bg-zinc-700 hover:bg-gray-50 text-center transition">
            @if($this->{$preview})
                {{-- Preview Image with Change Option --}}
                <div class="flex relative items-center justify-center w-full h-full">
                    <img src="{{ $this->{$preview} }}" alt="Preview" class="max-w-full h-full object-contain rounded-lg mb-2">
                    <span class="absolute top-35 border border-primary left-1/2 transform -translate-x-1/2 -translate-y-1/2 inline-flex items-center px-4 py-2 text-sm font-semibold text-white bg-primary-600 rounded-full hover:bg-primary-600/90 transition">
                        Change File
                    </span>
                    <span wire:click="removeImage('{{ $model }}', '{{ $preview }}')"
                          class="absolute top-4 border border-red-500 left-11/12 transform -translate-x-1/2 -translate-y-1/2 inline-flex items-center px-1 py-1 text-sm font-semibold text-white bg-primary-600 rounded-full hover:bg-primary-600/90 transition">
                      <x-icons.cancel />
                    </span>

                </div>
            @else

                <div class="flex flex-col items-center justify-center text-gray-500 space-y-2">
                    <div class="w-10 h-10 flex items-center justify-center rounded-full bg-[#F9F5FF] text-[#6941C6]">
                        <x-icons.upload class="w-5 h-5" />
                    </div>
                    <p class="text-sm text-[#858D9D]">
                         Click to upload file
                    </p>

                </div>
            @endif
        </label>
    </div>

        <input id="{{ $id }}" type="file" class="sr-only" wire:model="{{ $model }}"/>

        @error($model)
        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    @else
        {{-- View Mode--}}
        @if($this->{$preview})
            <div class="flex flex-col items-center justify-center w-full h-48 border py-1 dark:border-white/10 rounded-2xl text-center">
                <div class="flex relative items-center justify-center w-full h-full">
                    <img src="{{ $this->{$preview} }}" alt="Preview" class="max-w-full h-full object-contain rounded-lg mb-2">

                </div>
            </div>
        @else
            <div class="flex flex-col items-center justify-center w-full h-48 border py-1 dark:border-white/10 rounded-2xl text-center">
                <div class="flex relative items-center justify-center w-full h-full">
                  <x-no-img-placeholder />
                </div>
            </div>
        @endif
    @endif
</div>
