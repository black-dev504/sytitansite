<?php

namespace App\Livewire;

use App\Models\Dog;
use Livewire\Component;

class Bitches extends Component
{
    public function render()
    {
        return view('livewire.bitches', [
            'bitches' => Dog::whereHas('tags', fn($query) => $query->where('name', 'bitch'))->get()
        ]);
    }
}
