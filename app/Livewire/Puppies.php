<?php

namespace App\Livewire;

use App\Models\Dog;
use Livewire\Component;

class Puppies extends Component
{
    public function render()
    {
        return view('livewire.puppies', [
            'puppies' => Dog::whereHas('tags', fn($query) => $query->where('name', 'puppy'))->get()
        ]);
    }
}
