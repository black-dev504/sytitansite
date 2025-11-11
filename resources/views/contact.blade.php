@extends('layouts.app')


@section('title', 'Contact Us - SYTITAN')
@section('logo', 'assets/images/logo.svg')
@section('navbar-bg', 'bg-white border-b border-zinc-900/20')
@section('navbar-text', 'text-gray-900')
@section('textColor', 'text-gray-900')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-white via-60%  via-white to-primary/90  flex">
    <section class="flex flex-col lg:flex-row gap-18 px-4 md:px-8 lg:px-16 xl:px-30 mt-20 pb-10">
        <form class="w-full lg:w-1/2 overflow-x-hidden" method="POST" action="{{ route('contact.store') }}">
            @csrf
            @if (session('success'))
                <div id="success-message"
                     class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 transition-opacity duration-500"
                     role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <span class="text-primary text-[16px] flex gap-x-4 mb-2">Talk to us today</span>
            <h1 class="text-[#040815] text-2xl md:text-3xl xl:text-4xl font-medium whitespace-normal">
                Let’s Build the Next Champion — Together</h1>
            <p class="text-[#596780] text-base md:text-lg lg:text-xl mt-6 font-light">
                We work closely with you to help you find, reserve, and ship your perfect American Bully anywhere in the world.
                From selecting the right pup to handling international delivery.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 mt-10 gap-4 text-[#344054]">
                <div class="flex flex-col px-0.5">
                    <label class="text-[#344054] text-sm  mb-2 font-medium">First Name*</label>
                    <input type="text" placeholder="John" name="first_name" value="{{ old('first_name') }}"
                           class="px-3 py-2 rounded-lg border border-[#D0D5DD] focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div class="flex flex-col px-0.5">
                    <label class="text-[#344054] text-sm  mb-2 font-medium">Last Name*</label>
                    <input type="text" placeholder="Doe" name="last_name" value="{{ old('last_name') }}"
                           class="px-3 py-2 rounded-lg border border-[#D0D5DD] focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div class="flex flex-col px-0.5">
                    <label class="text-[#344054] text-sm  mb-2 font-medium">Email*</label>
                    <input type="email" placeholder="Email address" name="email" value="{{ old('email') }}"
                           class="px-3 py-2 rounded-lg border border-[#D0D5DD] focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div class="flex flex-col px-0.5">
                    <label class="text-[#344054] text-sm  mb-2 font-medium">Phone</label>
                    <input type="text" placeholder="phone" name="phone" value="{{ old('phone') }}"
                           class="px-3 py-2 rounded-lg border border-[#D0D5DD] focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>
            <div class="w-full">
                <div class="flex flex-col px-0.5 mt-4 text-[#344054]">
                    <label class="text-[#344054] text-sm  mb-2 font-medium">Message*</label>
                    <textarea placeholder="Leave us a message" name="message"
                              class="px-3 py-2 h-32 rounded-lg border border-[#D0D5DD] focus:outline-none focus:ring-2 focus:ring-primary">{{ old('message') }}</textarea>
                </div>
            </div>
            <div class="flex flex-col mt-2">
                <div class="flex gap-2 mt-2">
                    <input type="checkbox" id="consent" name="consent" value="1" class="mt-1 bg-white">
                    <div class="flex flex-col px-0.5">
                        <label for="consent" class="text-[#181818] text-[13.5px] w-fit mt-1 font-light">
                            By submitting your information, you agree to SYTITAN's
                            <a href="#" class="underline">Terms of Service</a> and
                            <a href="#" class="underline">Privacy Policy</a>.
                        </label>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-primary text-white rounded-lg py-4 mt-10">Send Message</button>
        </form>

    <section class="w-full lg:w-1/2 flex items-stretch justify-center order-first lg:order-last mb-8 lg:mb-0">
        <img src="{{ asset('assets/images/customerservice.png') }}" alt="Contact Illustration"
             class="object-cover w-full h-full  rounded-lg">
    </section>

    </section>



</div>
@endsection
