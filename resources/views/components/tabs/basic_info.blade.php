@props([
    'editing' => false,
    'dog' => ''
])
<div class="border rounded-lg p-4 dark:border-white/10">

    <div class="flex items-center justify-between mb-4">
        <h2 class="font-medium dark:text-zinc-400 text-xl">Basic Info</h2>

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

    @if($editing)
        <div class=" flex flex-col gap-3 border dark:border-white/10 rounded-xl w-full p-2">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                <flux:input label="Serial No *" wire:model="edit.serial_no" :value="$dog->serial_no" />
                <flux:input label="Dog name *" wire:model="edit.name" :value="$dog->name"/>
                <flux:input label="Age *" wire:model="edit.age" :value="$dog->age"/>
                <flux:input label="Class *" wire:model="edit.class" :value="$dog->class" />
                <flux:input label="Gender *" wire:model="edit.gender" :value="$dog->gender" />
                <flux:input label="Color *" wire:model="edit.color" :value="$dog->color" />
                <flux:input label="Height *" wire:model="edit.height" :value="$dog->height" />
                <flux:input label="Head Size *" wire:model="edit.head_size" :value="$dog->head_size" />
            </div>
        </div>

    @else

    <div class=" flex flex-col gap-3 border dark:border-white/10 rounded-xl w-full p-2">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
            <flux:input label="Serial No *" :value="$dog->serial_no" disabled/>
            <flux:input label="Dog name *" :value="$dog->name"  disabled/>
            <flux:input label="Age *" :value="$dog->age" disabled/>
            <flux:input label="Class *" :value="$dog->class"  disabled/>
            <flux:input label="Gender *" :value="$dog->gender"  disabled/>
            <flux:input label="Color *" :value="$dog->color"  disabled/>
            <flux:input label="Height *" :value="$dog->height"  disabled/>
            <flux:input label="Head Size *" :value="$dog->head_size" disabled/>
        </div>
    </div>


    @endif
</div>
