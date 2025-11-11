<?php

namespace App\Livewire;

use App\Models\Dog;
use Livewire\Component;

class ViewProfile extends Component
{
    public Dog $dog;
    public $mainImage;
    public $sideImages = [];
    public $id;
    public $similarDogs = [];

    public function setMainImage($image)
    {
        $this->mainImage = $image;
    }
    public function mount(Dog $dog)
    {
        $this->dog = $dog;
        $this->mainImage = $dog->display_image;
        $this->sideImages = [$this->mainImage, ...$dog->additional_images];
        $tags = $this->dog->tags->pluck('name')->toArray();

        $this->similarDogs = Dog::whereHas('tags', function ($query) use ($tags) {
        $query->whereIn('name', $tags);
    })->where('id', '!=', $this->dog->id)->inRandomOrder()->take(3)->get();


    }

    public function render()
    {
        return view('livewire.view-profile', [
            'dog' => $this->dog,
        ]);
    }
}
