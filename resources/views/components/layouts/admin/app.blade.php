<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800 overscroll-y-contain">
<flux:sidebar sticky stashable class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
    <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

    <a href="{{ route('admin.dashboard') }}"
       class="me-5 dark:bg-zinc-300 dark:rounded-xl flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
        <x-icons.logo />
    </a>

    <flux:navlist variant="outline">
        <flux:navlist.group :heading="__('')" class="grid">
            <flux:navlist.item icon="home" :href="route('admin.dashboard')" :current="request()->routeIs('admin.dashboard')"
                               class="mt-2 data-current:!bg-primary data-current:!border-transparent  data-current:text-zinc-800"
                               wire:navigate>
                {{ __('Dashboard') }}
            </flux:navlist.item>
            <flux:navlist.item icon="home" :href="route('admin.dogs.list')" :current="request()->routeIs('admin.dogs.list')"
                               class="mt-2 data-current:!bg-primary data-current:!border-transparent  data-current:text-zinc-800"
                               wire:navigate>
                {{ __('Dogs') }}
            </flux:navlist.item>
            <flux:navlist.item icon="chart-bar" :href="route('admin.dogs.sales')" :current="request()->routeIs('admin.dogs.sales')"
                               class="mt-2 data-current:!bg-primary data-current:!border-transparent  data-current:text-zinc-800"
                               wire:navigate>
                {{ __('Sales') }}
            </flux:navlist.item>

        </flux:navlist.group>
    </flux:navlist>

    <flux:spacer />

    <!-- Desktop User Menu -->
    <flux:dropdown class="hidden lg:block" position="bottom" align="start">
        <flux:profile :name="auth()->user()->name" initials="SY"
                      icon:trailing="" />

        <flux:menu class="w-[220px]">
            <flux:menu.radio.group>
                <div class="p-0 text-sm font-normal">
                    <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                            <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                <span
                                    class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
SY                                </span>
                            </span>

                        <div class="grid flex-1 text-start text-sm leading-tight">
                            <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                            <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                        </div>
                    </div>
                </div>
            </flux:menu.radio.group>

            <flux:menu.separator />

            <flux:menu.radio.group>
                <flux:menu.item href="#" icon="cog" wire:navigate>{{ __('Settings') }}
                </flux:menu.item>
            </flux:menu.radio.group>

            <flux:menu.separator />

            <form method="POST" action="" class="w-full">
                @csrf
                <flux:menu.item as="button" type="submit" icon="arrow-right" class="w-full">
                    {{ __('Log Out') }}
                </flux:menu.item>
            </form>
        </flux:menu>
    </flux:dropdown>
</flux:sidebar>

<!-- Mobile User Menu -->
<flux:header class="border-b">
    <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

    <flux:spacer />

    <flux:radio.group x-data variant="segmented" x-model="$flux.appearance">
        <flux:radio value="light" icon="sun" />
        <flux:radio value="dark" icon="moon" />
        <flux:radio value="system" icon="computer-desktop" />
    </flux:radio.group>

    <flux:dropdown position="top" align="end">
        <flux:profile initials="us" icon-trailing="chevron-down" />

        <flux:menu>
            <flux:menu.radio.group>
                <div class="p-0 text-sm font-normal">
                    <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                            <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                <span
                                    class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
                                        SY
                                </span>
                            </span>

                        <div class="grid flex-1 text-start text-sm leading-tight">
                            <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                            <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                        </div>
                    </div>
                </div>
            </flux:menu.radio.group>

            <flux:menu.separator />

            <flux:menu.radio.group>
                <flux:menu.item href="#" icon="cog" wire:navigate>
                    {{ __('Settings') }}
                </flux:menu.item>
            </flux:menu.radio.group>

            <flux:menu.separator />

            <form method="POST" action="" class="w-full">
                @csrf
                <flux:menu.item as="button" type="submit" icon="arrow-right" class="w-full">
                    {{ __('Log Out') }}
                </flux:menu.item>
            </form>
        </flux:menu>
    </flux:dropdown>
</flux:header>

    <flux:main>

    {{ $slot }}
    </flux:main>

@fluxScripts
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script>
    document.addEventListener('livewire:initialized', () => {
        Livewire.on('show-toast', (data) => {
            const eventData = Array.isArray(data) ? data[0] : data;

            const icons = {
                success: `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#00b09b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22,4 12,14.01 9,11.01"></polyline>
            </svg>`,

                error: `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ff5f6d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="15" y1="9" x2="9" y2="15"></line>
                <line x1="9" y1="9" x2="15" y2="15"></line>
            </svg>`,

                warning: `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#f093fb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                <line x1="12" y1="9" x2="12" y2="13"></line>
                <line x1="12" y1="17" x2="12.01" y2="17"></line>
            </svg>`,

                info: `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="16" x2="12" y2="12"></line>
                <line x1="12" y1="8" x2="12.01" y2="8"></line>
            </svg>`
            };
            const backgroundColor = '#4b5563';
            const icon = icons[eventData.type] || icons.info;

            const toastContent = `
            <div style="z-index:50; display: flex; align-items: center; gap: 10px; line-height: 1.4;">
                <div style="flex-shrink: 0;">${icon}</div>
                <div style="flex: 1;">${eventData.message}</div>
            </div>
        `;
            Toastify({
                text: toastContent,
                duration: 4000,
                gravity: "top",
                position: "right",
                backgroundColor: backgroundColor,
                stopOnFocus: true,
                escapeMarkup: false,
                style: {
                    borderRadius: "8px",
                    fontSize: "14px",
                    fontWeight: "500",
                    padding: "12px 16px", // Better padding
                },
                onClick: function () {
                    this.hideToast();
                }
            }).showToast()

        });

    });


</script>
</body>

</html>
