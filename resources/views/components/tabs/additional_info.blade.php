@props([
    'editing' => false,
    'dog' => '',
    'tags' => [],
    'registries' => [],
])

<div class="border rounded-lg p-4 dark:border-white/10">

    <div class="flex items-center justify-between mb-4">
        <h2 class="font-medium dark:text-zinc-400 text-xl">Additonal Info</h2>

        @if (!$editing)
            <flux:button icon="pencil" color="gray"  wire:click="startEditing">
                Edit Info
            </flux:button>
        @else
            <div class="flex gap-2">
                <flux:button variant="danger" wire:click="cancel">Cancel</flux:button>
                <flux:button color="primary" wire:click="updateInfo">Save</flux:button>
            </div>
        @endif
    </div>

    @if(!$editing)
          <div class=" flex flex-col gap-3 border dark:border-white/10 rounded-xl w-full p-2">
        <flux:input label="Pedigree *" :value="$dog->pedigree" disabled />
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
            <flux:checkbox.group  label="Tags *">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 border dark:border-white/10 rounded-xl p-4">
                    @forelse($dog->tags as $tag)
                        <flux:checkbox
                            label="{{ $tag->name }}"
                            value="{{ $tag->id }}"
                            checked
                            disabled
                        />
                    @empty
                        <p class="text-gray-500 dark:text-gray-400 col-span-2 text-center py-4">
                            No tags available
                        </p>
                    @endforelse
                </div>
            </flux:checkbox.group>

            <flux:checkbox.group  label="Registries *">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 border dark:border-white/10 rounded-xl p-4">
                    @forelse($dog->registries as $registry)
                        <flux:checkbox
                            label="{{ $registry->name }}"
                            value="{{ $registry->id }}"
                            checked
                            disabled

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
            label="Description"
            row="3"
            :value="$dog->description"
            disabled
        />
        <flux:field variant="">
            <flux:label>For Sale</flux:label>
            <flux:switch  :checked="$dog->sale_status->value === 1" disabled/>
            <flux:error name="status"/>
        </flux:field>
    </div>
    @else
        <div class=" flex flex-col gap-3 border dark:border-white/10 rounded-xl w-full p-2">
            <flux:input label="Pedigree *" wire:model="edit.pedigree" :value="$dog->pedigree"  />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                <flux:checkbox.group wire:model="dogTags" label="Tags *">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 border dark:border-white/10 rounded-xl p-4">
                        @forelse($tags as $tag)
                            <flux:checkbox
                                key="{{$tag->id}}"
                                label="{{ $tag->name }}"
                                value="{{ $tag->id }}"
                                :checked="in_array($tag->id, $this->dogTags ?? [])"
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
                                key="{{$registry->id}}"
                                label="{{ $registry->name }}"
                                value="{{ $registry->id }}"
                                :checked="in_array($registry->id, $this->dogRegistries ?? [])"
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
                wire:model="edit.description"
                label="Description"
                row="3"
                placeholder="Short description.SHORT!!!..."
            />
            <flux:field variant="">
                <flux:label>For Sale</flux:label>
                <flux:switch wire:model.live="edit.sale_status"/>
                <flux:error name="edit.sale_status"/>
            </flux:field>
        </div>
    @endif

</div>
