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

    <header  class="px-4 sm:px-8 lg:px-24 py-4 lg:py-6 flex items-center justify-between w-full transition-all duration-300 {{ $bgColor }} {{$textColor}}">

        <a href="{{route('home')}}">
            <img  src="{{asset($logo)}}" alt="logo" class="">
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
                     <a class="text-primary transition-colors" :class="{ 'text-primary font-medium: checkActiveRoute('' }" href="{{route('contact.store')}}">Contact Us</a>
                </li>

                </ul>
        </nav>
    </header>
</div>
