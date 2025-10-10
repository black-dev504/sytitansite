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

    public function setMainImage($image)
    {
        $this->mainImage = $image;
    }
    public function mount(Dog $dog)
    {
        $this->dog = $dog;
        $this->mainImage = $dog->display_image;
        $this->sideImages = [$this->mainImage, ...$dog->additional_images];


        logger($this->sideImages);

    }

    public function render()
    {
        $tags = $this->dog->tags->pluck('name')->toArray();
        return view('livewire.view-profile', [
            'dog' => $this->dog,
            'similarDogs' => Dog::whereHas('tags', function ($query) use ($tags) {
                                $query->whereIn('name', $tags);
                            })->where('id', '!=', $this->dog->id)->inRandomOrder()->take(3)->get()
        ]);
    }
}
