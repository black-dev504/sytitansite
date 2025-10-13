@props([
    'title' => '',
    'model' => '',
])

<div class="flex py-1 gap-2 items-center">
    <span class="font-bold text-sm min-w-[100px]">{{$title}}:</span>
    <input wire:model="{{$model}}" class="break-words text-gray-300 " />
</div>
