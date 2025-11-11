<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">

        {{-- Header Actions --}}
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Invoice for {{ strtoupper($dog->name) }}</h1>

            <div class="flex space-x-3">
                <button wire:click="downloadPdf"
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    <span wire:loading.remove wire:target="downloadPdf">Download PDF</span>
                    <span wire:loading wire:target="downloadPdf">Downloading...</span>
                </button>
                <!-- Todo: add status btn -->
            </div>
        </div>

        {{-- Invoice Preview --}}
        <div class=" rounded-lg shadow p-8 bg-gray-100">

            <div class="flex justify-between w-full mb-8">
                <img src="{{ asset('assets/images/logo.svg') }}" alt="Logo" class="h-24" />
                <div class="flex flex-col">
                    <h2 class="text-2xl text-gray-900 font-medium mb-2">Dog invoice</h2>
                    <p class="text-gray-600 font-bold">{{ strtoupper(config('app.organization.name')) }}</p>
                    <p class="text-gray-600">{{config('app.organization.phone')}}</p>
                    <p class="text-gray-600">{{config('app.organization.email')}}</p>
                    <p class="text-gray-600">{{config('app.organization.address')}}</p>
                </div>

            </div>

            <div class="flex justify-between w-full mb-8 bg-gray-200 p-2">
                {{-- Organization Info --}}
                <div>
                    <h2 class="text-2xl text-gray-900 font-medium mb-2">Bill To</h2>
                    <p class="text-gray-600">{{ $invoice->client_name }}</p>
                    <p class="text-gray-600">{{ $invoice->client_phone }}</p>
                    <p class="text-gray-600">{{ $invoice->client_email }}</p>
                    <p class="text-gray-600">{{ $invoice->client_address }}</p>
                </div>

                <div class="flex flex-col mt-4">
                    <x-invoice-detail title="Invoice No" :value="$invoice->invoice_number" />
                    <x-invoice-detail title="Invoice Date" :value="$invoice->created_at" />
                </div>

            </div>

            {{-- Invoice Details --}}

            <div class="mb-8">
                <h4 class="text-xl font-medium mb-3 text-gray-900">Dog Info</h4>
                <div class=" flex flex-col gap-1   w-full p-2 border-y-2">
                    <x-invoice-detail title="Serial_no" :value="$dog->serial_no" />
                    <x-invoice-detail title="Name" :value="$dog->name" />
                    <x-invoice-detail title="Age" :value="$dog->age" />
                    <x-invoice-detail title="Gender" :value="$dog->gender" />
                    <x-invoice-detail title="Class" :value="$dog->class" />
                    <x-invoice-detail title="Color" :value="$dog->color" />
                </div>

            </div>

            <div class="mb-8">
                <h4 class="text-xl font-medium text-gray-900 mb-3">Payment Info</h4>
                <div class=" flex flex-col gap-1 border-y-2 w-full p-2">
                    <x-invoice-detail title="Payment Type" :value="$invoice->payment_type" />
                    <x-invoice-detail title="Payment Method" :value="$invoice->payment_method" />
                    <x-invoice-detail title="Currency" :value="$invoice->currency" />
                    <x-invoice-detail title="Amount" :value="$invoice->price" />
                    <x-invoice-detail title="Retainer paid" :value="$invoice->deposit ?: '-'" />
                    <!-- Todo::  implement proper amound due calc by removing the deposit from price -->
                    <x-invoice-detail title="Amount due" :value="$invoice->price" />
                </div>

            </div>


            {{-- Totals --}}
            <div class="flex justify-end mb-8">
                <div class="w-80 space-y-2">
                    <div class="flex justify-between text-xl font-bold border-t pt-2">
                        <span class="text-gray-900">Total:</span>
                        <span class="text-gray-600">${{ number_format($invoice->price, 2) }}</span>
                    </div>
                </div>
            </div>

            {{-- Notes --}}
            @if($invoice->note)
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
                    <p class="font-medium mb-1">Notes:</p>
                    <p class="text-gray-700">{{ $invoice->note }}</p>
                </div>
            @endif

            <div class=" border-l-4 bg-red-100 border-red-400 p-4 rounded">
                <p class="font-medium mb-1 text-red-600">Important:</p>
                <p class="text-gray-700">This invoice shall remain valid for forty-eight (48) hours from the date of issuance for the purpose of securing full payment or the agreed-upon initial deposit. Payment must be made within this period to confirm reservation of the specified dog. <br> This document does not constitute proof of payment and shall not be considered a binding sales agreement or transfer of ownership until the deposit or full payment has been received and acknowledged by SY TITAN.</p>
            </div>

            <!-- Todo: add social media handles  -->
        </div>
    </div>

</div>
