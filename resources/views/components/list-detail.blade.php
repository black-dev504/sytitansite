@props([
    'title' => '',
    'value' => '',
])

<div class="flex py-1 gap-6 items-center">
    <span {{ $attributes->merge(['class' => 'font-bold text-xl min-w-[120px]']) }}>
    {{ $title }}:
</span>

    <span class="break-words text-gray-300 ">{{ucwords($value)}}</span>
</div>
