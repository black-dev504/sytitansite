@props([
    'bgColor' => 'bg-transparent',
    'textColor' => 'text-[#181818]',
    'mobileMenuBg' => 'bg-white',
    'mobileMenuTextColor' => 'text-gray-800',
    'logo' => 'assets/images/logo.svg',
    ])

<div x-data="{
    'isScrolled': false,
    'isMobileMenuOpen': false,
    'currentRoute': '{{ request()->route()->getName() }}',
     checkActiveRoute(routeName) {
        return this.currentRoute === routeName;
    }

 }" class="relative">

    <header  class="px-4 sm:px-8 lg:px-24 py-4 lg:py-6 flex items-center justify-between w-full transition-all duration-300 {{ $bgColor }}"
             :class="{
                'fixed top-0 left-0 right-0 z-50 shadow-md bg-white backdrop-blur-sm bg-opacity-90': isScrolled,
                '{{ $textColor }}': !isScrolled,
                'text-gray-800': isScrolled
             }">

        <a href="{{route('home')}}">
            <img x-show="!isScrolled" src="{{asset($logo)}}" alt="logo" class="">
            <img x-show="isScrolled" src="{{asset('assets/images/light-logo.svg')}}" alt="logo" class="w-[140px] lg:w-[184px] h-[24px] lg:h-[30px]" x-cloak>
        </a>


        <nav class="hidden lg:block">
            <ul class="flex gap-8 xl:gap-10 items-center text-lg tracking-wide">
                <li>
                     <a  class="hover:text-primary transition-colors" :class="{ 'text-primary font-medium: checkActiveRoute('' }" href="{{route('home')}}">Home</a>
                </li>
                <li>
                     <a class="hover:text-primary transition-colors" :class="{ 'text-primary font-medium: checkActiveRoute('' }" href="{{route('home')}}">About Us</a>
                </li>
                <li>
                    <a class="hover:text-primary transition-colors" :class="{ 'text-primary font-medium: checkActiveRoute('' }" href="{{route('home')}}">Our Program</a>
                </li>
                <li>
                     <a class="text-primary transition-colors" :class="{ 'text-primary font-medium: checkActiveRoute('' }" href="{{route('home')}}">Contact Us</a>
                </li>

                </ul>
        </nav>
    </header>
</div>
