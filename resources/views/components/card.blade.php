@props([
    'title' => '',
    'value' => '',
    ])

<div class="col-span-1 border dark:border-white/10 rounded-2xl p-6 flex flex-col gap-y-4">
    <div class="w-10 h-10 rounded-full border dark:border-white/10 dark:bg-zinc-400 flex items-center justify-center">
        <x-icons.spiral />
    </div>

    <p class="text-[#475467] dark:text-zinc-400 font-medium text-base">
        {{ $title }}
    </p>

    <div class="w-full flex justify-between items-center">
        <span class="text-[#101828] dark:text-zinc-400 text-4xl font-semibold">{{ $value }}</span>
    </div>
</div>
