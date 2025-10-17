<?php

namespace App\Livewire;

use App\Models\Dog;
use Livewire\Component;

class AllDogs extends Component
{
    public function render()
    {
        return view('livewire.all-dogs', [
            'dogs' => Dog::all()
        ]);
    }
}
