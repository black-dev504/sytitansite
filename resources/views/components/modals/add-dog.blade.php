<flux:modal.trigger name="add-dog" xmlns:flux="http://www.w3.org/1999/html">
    <button class="bg-primary px-5 py-3 rounded-full ">
        + Add New Dog
    </button>
</flux:modal.trigger>

<flux:modal name="add-dog" class="lg:min-w-4xl md:min-w-2xl ">
    <div class="space-y-6">
        <flux:heading size="xl">Add New Dog Data</flux:heading>
            <h4 class="text-xl font-medium ">Images</h4>
            <div class=" flex flex-col gap-3 border dark:border-white/10 rounded-xl w-full p-2">
                <x-img-upload model="dog.display_image" label="Display Image *" preview="displayImagePreview"  :editing="true"/>
                <div class="grid grid-cols-1 gap-2 md:grid-cols-2">
                    <x-img-upload model="additionalImageOne"  label="Additional Image 1 "  preview="additionalImageOnePreview" :editing="true" />
                    <x-img-upload model="additionalImageTwo" label="Additional Image 2" preview="additionalImageTwoPreview" :editing="true"/>
                </div>
            </div>
        <h4 class="text-xl font-medium ">Basic Info</h4>
        <div class=" flex flex-col gap-3 border dark:border-white/10 rounded-xl w-full p-2">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                <flux:input label="Serial No *" wire:model="dog.serial_no" placeholder="eg. GRM12X"/>
                <flux:input label="Dog name *" wire:model="dog.name" placeholder="e.g Hades"/>
                <flux:input label="Age *" wire:model="dog.age" placeholder="age"/>
                <flux:input label="Class *" wire:model="dog.class" placeholder="e.g pocket"/>
                <flux:input label="Gender *" wire:model="dog.gender" placeholder="gender"/>
                <flux:input label="Color *" wire:model="dog.color" placeholder="e.g brown"/>
                <flux:input label="Height *" wire:model="dog.height" placeholder='e.g 15"'/>
                <flux:input label="Head Size *" wire:model="dog.head_size" placeholder='e.g 22"'/>
            </div>
        </div>
        <h4 class="text-xl font-medium ">Additional Info</h4>
        <div class=" flex flex-col gap-3 border dark:border-white/10 rounded-xl w-full p-2">
            <flux:input label="Pedigree *" wire:model="dog.pedigree" placeholder="pedigree"/>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                <flux:checkbox.group wire:model="dogTags" label="Tags *">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 border dark:border-white/10 rounded-xl p-4">
                        @forelse($tags as $tag)
                            <flux:checkbox
                                label="{{ $tag->name }}"
                                value="{{ $tag->id }}"
                            />
                        @empty
                            <p class="text-gray-500 dark:text-gray-400 col-span-2 text-center py-4">
                                No tags available
                            </p>
                        @endforelse
                    </div>
                </flux:checkbox.group>

                <flux:checkbox.group wire:model="dogRegistries" label="Registries *">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 border dark:border-white/10 rounded-xl p-4">
                        @forelse($registries as $registry)
                            <flux:checkbox
                                label="{{ $registry->name }}"
                                value="{{ $registry->id }}"
                            />
                        @empty
                            <p class="text-gray-500 dark:text-gray-400 col-span-2 text-center py-4">
                                No registry available
                            </p>
                        @endforelse
                    </div>
                </flux:checkbox.group>
            </div>
            <flux:textarea
                wire:model="dog.description"
                label="Description"
                row="3"
                placeholder="Short description.SHORT!!!..."
            />
            <flux:field variant="">
                <flux:label>For Sale</flux:label>
                <flux:switch wire:model.live="dog.sale_status"/>
                <flux:error name="status"/>
                <span class="text-xs text-[#5B5B5B]">Toggle if the dog is for sale</span>
            </flux:field>
        </div>
        <flux:spacer />

        <flux:button wire:click="saveDog" class="px-4 py-3 rounded-full bg-blue-500">
            Save
        </flux:button>
    </div>
</flux:modal>
