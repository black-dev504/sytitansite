<?php

namespace App\Livewire;

use App\Models\Dog;
use Livewire\Component;

class ViewProfile extends Component
{
    public $dog;
    public $images = ['https://images.unsplash.com/photo-1517849845537-4d257902454a', 'https://images.unsplash.com/photo-1558788353-f76d92427f16', 'https://images.unsplash.com/photo-1517849845537-4d257902454a'];
    public $mainImage = 'https://images.unsplash.com/photo-1517849845537-4d257902454a';
    public $id;

    public function setMainImage($image)
    {
        $this->mainImage = $image;
    }
    public function mount(Dog $dog)
    {
        $this->dog = $dog;
//        $this->images = $dog->images;
    }

    public function render()
    {
        $tags = $this->dog->tags->pluck('name')->toArray();
        return view('livewire.view-profile', [
            'similarDogs' => Dog::whereHas('tags', function ($query) use ($tags) {
                                $query->whereIn('name', $tags);
                            })->where('id', '!=', $this->dog->id)->inRandomOrder()->take(3)->get()
        ]);
    }
}
