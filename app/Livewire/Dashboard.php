<?php

namespace App\Livewire;

use App\Enums\DogStatus;
use App\Enums\SaleStatus;
use App\Models\Dog;
use App\Models\Tag;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

#[layout('components.layouts.admin.app')]
class Dashboard extends Component
{
    #[On('updateStats')]
    public function updateStats()
    {
        $stats = $this->dogs;
        $this->dispatch('updateChart',
            status : [$stats['active_dogs'], $stats['pending_dogs'], $stats['suspended_dogs']],
            sale: [$stats['sale_count'], $stats['not_for_sale_count'], $stats['reserved']]
        );
        $this->dispatch('$refresh');
    }

    public function getDogsProperty()
    {
        return [
            'dogs' => Dog::all(),
            'total_count' => Dog::count(),
            'sale_count' => Dog::where('sale_status', SaleStatus::FORSALE->value)->count(),
            'not_for_sale_count' => Dog::where('sale_status', SaleStatus::NOTFORSALE->value)->count(),
            'stud_count' => Dog::whereHas('tags', fn($q) => $q->where('name', 'stud'))->count(),
            'reserved' => Dog::where('sale_status', SaleStatus::RESERVED->value)->count(),
            'bitch_count' => Dog::whereHas('tags', fn($q) => $q->where('name', 'bitch'))->count(),
            'active_dogs' => Dog::where('status', DogStatus::ACTIVE->value)->count(),
            'pending_dogs' => Dog::where('status', DogStatus::PENDING->value)->count(),
            'suspended_dogs' => Dog::where('status', DogStatus::SUSPENDED->value)->count(),
        ];
    }
    public function render()
    {
       $stats = $this->dogs;
        return view('livewire.dashboard',
        [

            'totalDogs' => $stats['total_count'],
            'forSale' => $stats['sale_count'],
            'notForSale' => $stats['not_for_sale_count'],
            'studCount' => $stats['stud_count'],
            'bitchCount' => $stats['bitch_count'],
            'activeDogs' => $stats['active_dogs'],
            'reservedDogs' => $stats['reserved'],
            'pendingDogs' => $stats['pending_dogs'],
            'suspendedDogs' => $stats['suspended_dogs'],
            ]);
    }
}
