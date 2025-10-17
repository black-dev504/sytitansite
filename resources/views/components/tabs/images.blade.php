@props([
    'editing' => false,
    'dog' => ''
])

<div class=" flex flex-col gap-3 border mt-4 dark:border-white/10 rounded-xl w-full p-2">

    <div class="flex items-center justify-between mb-4">
        <h2 class="font-medium dark:text-zinc-400 text-xl">Images</h2>

        @if (!$editing)
            <flux:button icon="pencil" color="gray"  wire:click="editImages">
                Edit Info
            </flux:button>
        @else
            <div class="flex gap-2">
                <flux:button variant="danger" wire:click="cancel">Cancel</flux:button>
                <flux:button color="primary" wire:click="updateImages">Save</flux:button>
            </div>
        @endif
    </div>

    <x-img-upload model="display_image" label="Display Image *" preview="displayImagePreview" :editing="$editing"/>
    <div class="grid grid-cols-1 gap-2 md:grid-cols-2">
        <x-img-upload model="additionalImageOne"  label="Additional Image 1 "  preview="additionalImageOnePreview" :editing="$editing" />
        <x-img-upload model="additionalImageTwo" label="Additional Image 2" preview="additionalImageTwoPreview" :editing="$editing"/>
    </div>
</div>
