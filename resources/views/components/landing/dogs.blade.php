<section class="w-full min-h-screen py-12 md:py-20 flex flex-col items-center justify-center xl:px-28 lg:px-14 px-4 sm:px-8 bg-gradient-to-bl from-primary/90 via-dark via-70% to-dark ">
    <div x-data="{
    currentIndex: 0,
    images: [
        'assets/images/stud.svg',
        'assets/images/bitch.svg',
        'assets/images/puppy.svg'
    ],
    steps: [
        'Premium Studs',
        'Healthy Bitches',
        'Promising Pups'
        ],

        init(){
            this.startRotation()
        },

        startRotation() {
            setInterval(()=>{
                this.currentIndex = (this.currentIndex + 1) % this.images.length
            },3000)
        }


    }"
         class="flex flex-col lg:flex-row gap-8 md:gap-12 lg:gap-28 items-center w-full mx-auto p-4 sm:p-6">
        <!-- Image Section -->
        <template x-for="(image,index) in images" :key="index">
            <div x-show="currentIndex === index" class="rounded-xl shadow-lg  overflow-hidden flex-1 w-full lg:w-1/2">
                <img :src="image" :alt="Dog Image - 'index'"
                    class="w-full h-auto max-h-[350px] md:max-h-none object-cover">
            </div>
        </template>

        <!-- Text Section -->
        <div class="flex-1 w-full lg:w-1/2 text-white text-center lg:text-left">
            <h2 class="text-3xl sm:text-4xl font-semibold pb-4 sm:pb-6">Meet Our Dogs</h2>

            <div class="border border-primary/10 bg-white/30 rounded-2xl max-w-md lg:mx-0 mx-auto px-6  md:p-12 relative">
                <template x-for="(step,index) in steps" :key="index">
                    <div class="flex items-center gap-4 h-20 md:h-28">

                        <div class="relative w-fit ">
                            <div class="w-10 h-10 rounded-full bg-[#F9F5FF] flex items-center justify-center relative  z-10"
                            :class="{'bg-primary text-white': currentIndex >= index, 'bg-[#F9F5FF]': currentIndex < index }">
                                <h1 x-text="index + 1" class="text-black font-semibold text-2xl"
                                                        :class="{'text-white': currentIndex >= index}"></h1>
                            </div>
                            <div x-show="index !== steps.length - 1">
                                 <div class="absolute w-[2px] left-1/2 bg-gray-300 h-24 top-4 z-0"
                                      :class="{'bg-primary text-white': currentIndex > index}"></div>
                            </div>
                        </div>

                        <span x-text="step" class="transition-colors duration-300 text-white font-medium text-lg md:text-[22px] "></span>
                    </div>

                </template>

            </div>

            <template x-for="(step,index) in steps" :key="index">
                <div x-show="currentIndex === index" class="mt-6 text-white/90 text-lg md:text-xl">
                    <div x-show="index === 0" class="flex flex-col gap-y-2">
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-300">“Studs That Define the Breed”</h1>
                        <p class="mt-2 text-base md:text-lg text-gray-500">Elite sires bred for power, structure, and temperament.</p>
                    </div>
                    <div x-show="index === 1" class="flex flex-col gap-y-2">
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-300">“Broodstock That Raise Champions”</h1>
                        <p class="mt-2 text-base md:text-lg text-gray-500">Top-quality dams selected for health, maternal instinct, and exceptional pedigrees.</p>
                    </div>

                    <div x-show="index === 2" class="flex flex-col gap-y-2">
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-300">“Next-Gen Pups — Beginnings of Greatness”</h1>
                        <p class="mt-2 text-base md:text-lg text-gray-500">Healthy, well-socialized puppies with early training foundations and promising structure.</p>
                    </div>
                </div>

            </template>

        </div>
    </div>
</section>
