<?php

namespace App\Livewire;

use App\Enums\DogStatus;
use App\Enums\SaleStatus;
use App\Models\Dog;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[layout('components.layouts.admin.app')]
class Sales extends Component
{
    use WithPagination;

    public  $selectedDog;
    public $invoice_no;

    public $personal_info = [
        'name'=> '',
        'phone' => '',
        'address' => ''
        ];
    public $payment = [
        'price' => '',
        'currency' => '',
        'date' => '',
        'terms' => '',

    ];

    public function generateInvoice(Dog $dog)
    {
        $this->invoice_no = '000';
        $this->selectedDog = $dog->toArray();

    }

    public function render()
    {
        return view('livewire.sales', [
            'dogs' => Dog::where('sale_status', SaleStatus::FORSALE)->orWhere('sale_status', SaleStatus::RESERVED)->orderBy('created_at', 'desc')->paginate(10),
        ]);
    }
}
