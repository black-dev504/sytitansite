@props([
    'title' => '',
    'model' => '',
    'value' => '',
])
@if(!$value)
    <div class="flex py-1 gap-2 items-center">
        <span class="font-bold text-sm min-w-[100px]">{{$title}}:</span>
        <input wire:model="{{$model}}" class="break-words text-gray-300 " />
    </div>

@else
    <div class="flex py-1 gap-6 items-center">
        <span class= 'font-bold text-sm text-gray-900 min-w-[70px]'>{{$title}}:</span>
        <span class="break-words text-gray-600 ">{{ucwords($value)}}</span>
    </div>
@endif
