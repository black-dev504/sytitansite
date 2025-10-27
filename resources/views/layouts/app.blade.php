<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Website for premium dogs" />
    <meta name="author" content="" />
    <meta name="email" content="sytitan1@gmail.com" />
    <meta name="version" content="1.0.0" />
    <meta name="og:title" content="SYTITAN" />
{{--    <meta name='og:image' content="{{ asset('assets/images/krystalhr-seo-image.png') }}" />--}}
    <meta property="og:description" content="SY TITAN is a top American Bully kennel in Nigeria. We breed world-class Bullies with pedigree bloodlines and ship internationally. Find your next champion today." />
    <meta name="keywords" content="SY TITAN, SY TITAN kennel, SY TITAN dogs, SY TITAN American Bully, American Bully kennel, American Bully breeder Nigeria, American Bully Africa, dog breeding Nigeria, international dog shipping, bully kennel Africa, bully puppies for sale, champion American Bully, bully stud service, exotic bully breeder, American Bully puppies Nigeria, top bully kennel, bully kennel export, premium bully dogs, pedigree American Bully">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <title>@yield('title', 'SYTITAN')</title>
    @fluxAppearance

    @yield('styles')
</head>

<body>
<x-navbar :logo="View::yieldContent('logo', 'assets/images/logo.svg')"  :bgColor="View::yieldContent('navbar-bg', 'bg-transparent')" :textColor="View::yieldContent('navbar-text', 'text-[#181818]')" :mobileMenuBg="View::yieldContent('mobile-menu-bg', 'bg-white')"
          :mobileMenuTextColor="View::yieldContent('mobile-menu-text', 'text-gray-800')" />

<main class="min-h-screen mx-auto w-full">
    @yield('content')
</main>

<x-footer />
@fluxScripts

<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        const button = document.getElementById('submit-button');
        const buttonText = document.getElementById('button-text');
        const buttonLoader = document.getElementById('button-loader');

        // Disable button and show loader
        button.disabled = true;
        buttonText.classList.add('opacity-0');
        buttonLoader.classList.remove('hidden');
    });

    document.addEventListener('DOMContentLoaded', function() {
        const successMessage = document.getElementById('success-message');
        if (successMessage) {
            setTimeout(() => {
                successMessage.style.opacity = '0';
                setTimeout(() => successMessage.remove(), 500);
            }, 3000);
        }
    });
</script>
</body>

</html>
