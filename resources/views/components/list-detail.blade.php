@props([
    'title' => '',
    'value' => '',
    'link' => null,
])

<div class="flex py-1 gap-6 items-center">
    <span {{ $attributes->merge(['class' => 'font-bold text-xl min-w-[120px]']) }}>
    {{ $title }}:
</span>

    @if ($link)
        <a href="{{ $link }}" target="_blank"
           class="break-words italic hover:underline text-primary">
            Click Here
        </a>
    @else
        <span class="break-words text-gray-300 ">{{ucwords($value)}}</span>
    @endif
</div>
