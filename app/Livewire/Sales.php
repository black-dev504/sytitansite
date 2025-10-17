<?php

namespace App\Livewire;

use App\Enums\DogStatus;
use App\Enums\SaleStatus;
use App\Models\Dog;
use App\Models\DogInvoice;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[layout('components.layouts.admin.app')]
class Sales extends Component
{
    use WithPagination;

    public  $selectedDog;
    public $invoice_number;

    public $details = [
        'client_name'=> '',
        'client_phone' => '',
        'client_address' => '',
        'client_email' => '',
        'price' => '',
        'payment_type' => '',
        'payment_method' => '',
        'amount_in_words' => '',
        'deposit' => '',
        'currency' => '',
        'note' => '',
        ];

    public function invoice(Dog $dog)
    {
        $this->selectedDog = $dog->toArray();
        $this->invoice_number = 'INV-'. $dog->id .strtoupper(uniqid());



    }

    public function generateInvoice()
    {

        $this->validate(
            [
                'details.client_name'     => 'required|string|max:255',
                'details.client_address'  => 'required|string|max:500',
                'details.client_email'    => 'nullable|email|max:255',
                'details.client_phone'    => 'required|string|max:50',
                'details.price'           => 'required|numeric|min:0',
                'details.note'            => 'nullable|string|max:1000',
                'details.currency'        => 'required|string|in:USD,EUR,NGN,GBP',
                'details.invoice_number' => 'nullable|string|unique:dog_invoices,invoice_number',
                'details.payment_type' => 'required|string',
                'details.payment_method' => 'required|string',
                'details.amount_in_words' => 'required|string|max:255',
                'details.deposit'         => 'nullable|numeric|min:0',
            ]
        );

        $this->details['invoice_number'] = $this->invoice_number;
        $this->details['dog_id'] = $this->selectedDog['id'];

        DogInvoice::create($this->details);
        $this->dispatch('show-toast',
            type: 'success',
            message: 'Invoice generated successfully'
        );
        $this->js('$flux.modal("invoice").close()');
        $this->reset('details','invoice_number');

    }

    public function generateContract(Dog $dog)
    {
        $this->selectedDog = $dog->toArray();

    }

    public function render()
    {
        return view('livewire.sales', [
            'dogs' => Dog::where('sale_status', SaleStatus::FORSALE)->orWhere('sale_status', SaleStatus::RESERVED)->orderBy('created_at', 'desc')->paginate(10),
        ]);
    }
}
