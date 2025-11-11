<section class="w-full min-h-screen xl:px-28 lg:px-14 px-8 py-20 flex flex-col items-center bg-gradient-to-b from-white via-60% via-primary to-dark text-white">
    <div class="flex flex-col items-center justify-center text-center xl:w-2/3 gap-y-7">
        <h4 class="text-gray-900 text-3xl md:text-4xl lg:text-5xl font-semibold">Start Your Journey With a Champion</h4>
        <p class="text-light text-base md:text-xl font-light">Connect with us to secure a world-class companion bred for temperament, structure, and loyalty.</p>
    </div>

    <div
        class="w-full bg-primary rounded-2xl flex lg:flex-row flex-col items-center justify-baseline xl:pl-12 pl-6 lg:pr-0 pr-6 relative mt-16">
        <div class="lg:w-1/2 flex flex-col gap-y-6 text-white py-10">
            <h5 class="font-semibold text-3xl md:text-4xl text-gray-800">Bring Home Your Titan!</h5>
            <p class="xl:text-2xl text-base lg:text-xl font-light">Reserve your pup today and join a legacy of strength, loyalty, and excellence in American Bullies.</p>
            <a href="{{route('dogs')}}"
               class="bg-white w-fit text-primary font-medium rounded-full px-10 py-4 hover:bg-white/90 duration-300 cursor-pointer">Explore Kennel</a>
        </div>

        <div class="w-1/2 lg:flex hidden pt-12 pl-12">
            <x-icons.vector />
        </div>

        <div
            class="absolute right-10 lg:flex hidden 2xl:w-[600px] xl:w-[450px] lg:w-[400px] h-[400px] justify-center items-center rounded-2xl border-2 border-white">
            <div class="w-full h-full">
                <img src="{{asset('assets/images/cta.svg')}}" alt="Mission Image" class="rounded-xl object-cover w-full h-full">
            </div>
        </div>

    </div>

</section>
