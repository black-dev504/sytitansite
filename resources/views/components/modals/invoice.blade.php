<flux:modal name="invoice" class="lg:min-w-4xl md:min-w-2xl " xmlns:flux="http://www.w3.org/1999/html">
    <div class="space-y-6">

        <flux:heading size="xl">Generate Dog Invoice</flux:heading>

        <h4 class="text-xl font-medium ">Dog Info</h4>
        <div class=" flex flex-col gap-3 border dark:border-white/10 rounded-xl w-full p-2">
            <x-invoice-detail title="Invoice_no" model="invoice_no" />
            <x-invoice-detail title="Serial_no" model="selectedDog.serial_no" />
            <x-invoice-detail title="Name" model="selectedDog.name" />
            <x-invoice-detail title="Breed" model="breed" />
            <x-invoice-detail title="Age" model="selectedDog.age" />
            <x-invoice-detail title="Gender" model="selectedDog.gender" />
            <x-invoice-detail title="Class" model="selectedDog.class" />
            <x-invoice-detail title="Color" model="selectedDog.color" />
        </div>

        <h4 class="text-xl font-medium ">Client Info</h4>
        <div class=" flex flex-col gap-3 border dark:border-white/10 rounded-xl w-full p-2">
            <div class="grid md:grid-cols-2 gap-3">
               <flux:input wire:model="personal_info.name" label="Name *" placeholder="eg. Frank jeff"/>
                <flux:input wire:model="personal_info.phone" label="Phone" placeholder="0000 0000" />
            </div>
            <flux:input wire:model="personal_info.address" label="address" placeholder="e.g 1st avenue" />
        </div>

        <h4 class="text-xl font-medium ">Payment Info</h4>
        <div class=" flex flex-col gap-3 border dark:border-white/10 rounded-xl w-full p-2">
            <div class="grid md:grid-cols-2 gap-3">
                <flux:input wire:model="payment.price" label="Price *" placeholder="eg. $1000"/>
                <flux:input wire:model="payment.currency" label="Currency *" placeholder="NGN" />
                <flux:select wire:model="payment.plan" label="Payment plan *"  >
                    <flux:select.option>Choose method...</flux:select.option>
                    <flux:select.option>Full payment</flux:select.option>
                    <flux:select.option>Payment plan</flux:select.option>
                    <flux:select.option> Cash + Puppy back </flux:select.option>
                    <flux:select.option>Straight Swap</flux:select.option>
                    <flux:select.option>Swap + Cash </flux:select.option>
                </flux:select>
                <flux:input wire:model="payment.method" label="Payment Method"  placeholder="e.g Bank Transfer" />
                <flux:input wire:model="payment.deposit" label="Deposit paid" placeholder="Dnter amount (if any)" />
                 <flux:input wire:model="payment.method" label="Amount in Words" placeholder="e.g Two million dollars only" />
            </div>
            <flux:textarea  wire:model="payment.notes" label="Additional Notes" placeholder="e.g Payment terms and conditions" />
        </div>

        <flux:spacer />

        <flux:button wire:click="saveDog" class="px-4 py-3 rounded-full bg-blue-500">
            Save
        </flux:button>
    </div>
</flux:modal>
