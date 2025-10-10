<?php

namespace App\Livewire;

use App\Models\Dog;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[layout('components.layouts.admin.app')]
class ManageDog extends Component
{
    public Dog $dog;

    public $display_image;
    public $displayImagePreview;
    public $additionalImageOne;
    public $additionalImageTwo;
    public $additionalImageOnePreview;
    public $additionalImageTwoPreview;

    public function mount(Dog $dog)
    {
        $this->dog = $dog;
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
