<section
    class="w-full min-h-screen py-12 md:py-20 flex flex-col items-center justify-center xl:px-28 lg:px-14 px-4 sm:px-8 bg-gradient-to-tr from-primary/90 via-white via-70% to-white">
    <h2 class="text-3xl sm:text-4xl font-semibold pb-8 sm:pb-12 text-gray-900 text-center">What Defines Us</h2>

    <div x-data="{ activeTab: 'Mission'}" class="w-full mx-auto">
        <!-- Tab Headers  -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 rounded-lg border  bg-gray-100 p-1 border-gray-200 w-full overflow-x-auto">
            <template x-for="(tab, index) in ['Mission', 'Vision', 'Values']" :key="index">
                <button @click="activeTab = tab"
                        class="rounded-lg px-4 py-3 w-full"
                        :class="{' bg-white border text-black shadow-md': activeTab === tab, 'text-gray-500 hover:bg-gray-300 ': activeTab !== tab }">
                    <span x-text="tab" class="inline"></span>
                </button>
            </template>
        </div>

        <!-- Tab Content-->
        <div class="w-full overflow-hidden mt-6 sm:mt-12">
                <template x-for="(tab, index) in ['Mission', 'Vision', 'Values']" :key="index">
                    <div   x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 "
                         x-transition:enter-end="opacity-100">

                        <div x-show="activeTab === tab" >
                            <template x-if="tab === 'Mission'">
                                <x-tabs.mission />
                            </template>

                            <template x-if="tab === 'Vision'">
                                <x-tabs.vision />
                            </template>

                            <template x-if="tab === 'Values'">
                                <x-tabs.values />
                            </template>
                        </div>
                    </div>
                </template>
        </div>

    </div>

</section>
