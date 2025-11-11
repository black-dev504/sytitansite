<section
    class="w-full md:min-h-screen flex flex-col items-center justify-between xl:px-28 lg:px-20 px-0 md:px-8 pt-8 lg:pt-20 bg-gradient-to-b from-dark via-dark via-70% to-primary gap-y-10">
     <div class="flex flex-col items-center px-8 md:px-0 gap-y-6 2xl:w-[70%] w-[100%] text-center">
        <h1 class="xl:text-[65px] text-3xl lg:text-5xl font-bold text-white/90 tracking-wide 2xl:leading-24 xl:leading-20">
            Purebred Passion Starts Here <br> Welcome to <span class="text-primary ">SY TITAN.</span>
        </h1>
        <p class="text-[#ACAFB1] text-base md:text-2xl">
            Proudly raising healthy, well-socialized American Bully dogs <br> with a focus on lineage, temperament, and lifelong companionship.</p>

        <a href="{{route('dogs')}}"
           class="px-8 py-4 bg-primary rounded-full text-white hover:bg-primary/80 duration-300 transition-colors cursor-pointer">Explore Kennel</a>
    </div>

    <div class="w-full flex items-end justify-center overflow-y-hidden rounded-t-lg">
        <img src="{{asset('assets/images/heropic.svg')}}" alt=""
             class="object-top object-cover w-full max-h-[610px]">
    </div>
</section>
