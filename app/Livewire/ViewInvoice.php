<?php

namespace App\Livewire;

use App\Models\Dog;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;

class ViewInvoice extends Component
{
    public $invoice;
    public Dog $dog;

    public function downloadPdf()
    {
        $pdf = Pdf::loadView('pdf.invoice', [
            'dog' => $this->dog,
            'invoice' => $this->invoice,
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, "invoice-{$this->invoice->invoice_number}.pdf");
    }

    public function mount(Dog $dog)
    {
        $this->invoice = $dog->invoice;
    }

    public function render()
    {
        return view('livewire.view-invoice', [
            'dog' => $this->dog,
            'invoice' => $this->invoice,
        ]);
    }
}
