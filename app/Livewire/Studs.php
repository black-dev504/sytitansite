<?php

namespace App\Livewire;

use App\Models\Dog;
use Livewire\Component;

class Studs extends Component
{
    public function render()
    {
        return view('livewire.studs', [
            'studs' => Dog::whereHas('tags', fn ($query) => $query->where('name', 'stud') )->get()
            ]);
    }
}
