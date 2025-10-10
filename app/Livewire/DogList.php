<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[layout('components.layouts.admin.app')]
class DogList extends Component
{
    public function render()
    {
        return view('livewire.dog-list');
    }
}
