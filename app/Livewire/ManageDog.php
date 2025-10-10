<?php

namespace App\Livewire;

use App\Models\Dog;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[layout('components.layouts.admin.app')]
class ManageDog extends Component
{
    public Dog $dog;

    public $display_image;
    public $originalValues;
    public $displayImagePreview;
    public $additionalImageOne;
    public $additionalImageTwo;
    public $additionalImageOnePreview;
    public $additionalImageTwoPreview;

    public $editing = false;
    public $edit;

    public function startEditing()
    {
        $this->editing = true;
        $this->edit = $this->originalValues;
    }

    public function cancel()
    {
        $this->editing = false;
        $this->edit = $this->originalValues;
    }

    public function setEditValues()
    {
        $this->edit = $this->originalValues;
    }

    public function save()
    {
       $validated = $this->validate([
            'edit.serial_no' => [
                'required',
                Rule::unique('dogs', 'serial_no')->ignore($this->dog->id),
            ],
            'edit.name' => 'required|string',
            'edit.age' => 'required|integer',
            'edit.gender' => 'required',
            'edit.height' => 'required|string',
            'edit.head_size' => 'required|string',
            'edit.color' => 'required|string',
            'edit.class' => 'required|string',
        ]);

        $this->dog->update($validated);
        $this->dog = $this->dog->fresh();
        $this->originalValues = $this->dog->toArray();
        $this->editing = false;

        $this->dispatch(
            'show-toast',
            type: 'success',
            message: 'Dog updated successfully.',
        );
    }

    public function mount(Dog $dog)
    {
        $this->dog = $dog;
        $this->originalValues = $dog->toArray();
        $this->displayImagePreview = $dog->display_image;
        if ($dog->additional_images)
        {
            $this->additionalImageOnePreview = $dog->additional_images[0];
            $this->additionalImageTwoPreview = $dog->additional_images[1] ?: null;
        }

    }

    public function render()
    {
        return view('livewire.manage-dog');
    }
}
