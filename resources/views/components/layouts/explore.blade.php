<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>{{ $title ?? config('app.name') }}</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
</head>
<body class="min-h-screen bg-gradient-to-bl from-zinc-800 via-dark via-80% to-primary">
    <flux:sidebar sticky collapsible class=" bg-gradient-to-b from-zinc-900 to-primary via-70% via-zinc-700 border-r border-zinc-700">
    <flux:sidebar.header>
        <flux:sidebar.brand
            href="{{route('home')}}"
            logo="{{asset('assets/images/sidebarlogo.svg')}}"
        />

        <flux:sidebar.collapse class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2" />
    </flux:sidebar.header>

    <flux:sidebar.nav>
        <flux:sidebar.item icon="home" href="{{route('dogs')}}" class="{{ request()->routeIs('dogs') ? '!bg-primary !text-black ' : '' }}" >All</flux:sidebar.item>
        <flux:sidebar.item icon="trophy"  href="{{route('dogs.studs')}}"  class="{{ request()->routeIs('dogs.studs') ? '!bg-primary !text-black ' : '' }}">STUDS</flux:sidebar.item>
        <flux:sidebar.item icon="fire" href="{{route('dogs.bitches')}}" class="{{ request()->routeIs('dogs.bitches') ? '!bg-primary !text-black ' : '' }}">BITCHES</flux:sidebar.item>
        <flux:sidebar.item icon="sparkles" href="{{route('dogs.puppies')}}" class="{{ request()->routeIs('dogs.puppies') ? '!bg-primary !text-black ' : '' }}">PUPPIES</flux:sidebar.item>
        <flux:sidebar.item icon="calendar" href="#">UPCOMING</flux:sidebar.item>


        <flux:sidebar.group expandable icon="star" heading="Favorites" class="grid">

        </flux:sidebar.group>
    </flux:sidebar.nav>

    <flux:sidebar.spacer />

    <flux:sidebar.nav>
        <flux:sidebar.item icon="cog-6-tooth" href="#">Settings</flux:sidebar.item>
        <flux:sidebar.item icon="inbox" href="#">Contact Us</flux:sidebar.item>
    </flux:sidebar.nav>

    <flux:dropdown position="top" align="start" class="max-lg:hidden">
        <flux:sidebar.item icon="link-slash" >Connect With Us </flux:sidebar.item>

        <flux:menu>
            <flux:menu.radio.group>

                <a href="https://www.facebook.com/share/198j9aDnkT/?mibextid=wwXIfr" target="_blank" rel="noopener noreferrer">
                    <flux:menu.radio ><x-icons.facebook /> <span class="ml-2">Facebook</span></flux:menu.radio>
                </a>
                <a href="https://www.instagram.com/getkrystalhr?igsh=NGo4YmRuenZ1cWIx&utm_source=qr" target="_blank" rel="noopener noreferrer">
                    <flux:menu.radio ><x-icons.instagram /> <span class="ml-2">Instagram</span></flux:menu.radio>
                </a>
                <a href="https://youtube.com/@sytitan?si=dRiIl9EusGVT7jdv" target="_blank" rel="noopener noreferrer">
                    <flux:menu.radio ><x-icons.youtube /> <span class="ml-2">Youtube</span></flux:menu.radio>

                </a>
                <a href="https://www.tiktok.com/@sytitan?_t=ZM-8xwGQQ0YMdB&_r=1" target="_blank" rel="noopener noreferrer">
                      <flux:menu.radio ><x-icons.tiktok /> <span class="ml-2">Tiktok</span></flux:menu.radio>
                </a>

            </flux:menu.radio.group>

            <flux:menu.separator />

            <p class="text-xs">&copy; {{ date('Y') }} SYTITAN. All rights reserved.</p>

        </flux:menu>
    </flux:dropdown>
</flux:sidebar>

    <flux:header class="lg:hidden">
    <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

    <flux:spacer />

    <flux:dropdown position="top" align="start">
        <flux:sidebar.item icon="link-slash" />

        <flux:menu>
            <flux:menu.radio.group>

                <a href="https://www.facebook.com/share/198j9aDnkT/?mibextid=wwXIfr" target="_blank" rel="noopener noreferrer">
                    <flux:menu.radio ><x-icons.facebook /> <span class="ml-2">Facebook</span></flux:menu.radio>
                </a>
                <a href="https://www.instagram.com/getkrystalhr?igsh=NGo4YmRuenZ1cWIx&utm_source=qr" target="_blank" rel="noopener noreferrer">
                    <flux:menu.radio ><x-icons.instagram /> <span class="ml-2">Instagram</span></flux:menu.radio>
                </a>
                <a href="https://youtube.com/@sytitan?si=dRiIl9EusGVT7jdv" target="_blank" rel="noopener noreferrer">
                    <flux:menu.radio ><x-icons.youtube /> <span class="ml-2">Youtube</span></flux:menu.radio>

                </a>
                <a href="https://www.tiktok.com/@sytitan?_t=ZM-8xwGQQ0YMdB&_r=1" target="_blank" rel="noopener noreferrer">
                    <flux:menu.radio ><x-icons.tiktok /> <span class="ml-2">Tiktok</span></flux:menu.radio>
                </a>

            </flux:menu.radio.group>

            <flux:menu.separator />

            <p class="text-xs">&copy; {{ date('Y') }} SYTITAN. All rights reserved.</p>

        </flux:menu>
    </flux:dropdown>
</flux:header>

    <flux:main class="!p-0">
    {{ $slot }}
</flux:main>

@fluxScripts
</body>
</html>
