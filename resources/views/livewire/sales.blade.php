<div>
    <div class="table-report table-report--tabulator">
        <div class="intro-y overflow-auto border dark:border-white/10 rounded-md">
            <table class="w-full table-auto">
                <thead>
                <tr class="bg-slate-50 dark:bg-zinc-700 border-b dark:border-white/10 text-sm">
                    <th class="px-5 py-3 text-left dark:text-white text-black font-medium">
                        Dog Name
                    </th>
                    <th class="px-5 py-3 text-left dark:text-white text-black font-medium">
                        Gender
                    </th>
                    <th class="px-5 py-3 text-left dark:text-white text-black font-medium">
                        Class
                    </th>
                    <th class="px-5 py-3 text-left dark:text-white text-black font-medium">
                        Age
                    </th>
                    <th class="px-10 py-3 text-left dark:text-white text-black font-medium">
                        Sale Status
                    </th>
                    <th class="px-10 py-3 text-left dark:text-white text-black font-medium">
                        Action
                    </th>
                </tr>
                </thead>
                <tbody>
                @foreach($dogs as $dog)
                    <tr class="text-black dark:text-white border-b dark:border-white/10 hover:bg-gray-50 dark:hover:bg-zinc-800/50">
                        <td class="px-5 py-4">
                            {{ $dog->name }}
                        </td>
                        <td class="px-5 py-4">
                            {{ $dog->gender }}
                        </td>
                        <td class="px-5 py-4">
                            {{ $dog->class }}
                        </td>
                        <td class="px-5 py-4">
                            {{ $dog->age }}
                        </td>
                        <td class="px-5 py-4">
                            <x-status-badge :status="$dog->sale_status->label()" :classes="$dog->status->classes()" />
                        </td>
                        <td class="px-10 py-4">

                            <div class="flex gap-2">
                                <flux:modal.trigger name="contract" xmlns:flux="http://www.w3.org/1999/html">
                                    <button  wire:click="generateContract({{$dog->id}})" class="px-4 py-3 rounded-full bg-primary ">
                                       Generate Contract
                                    </button>
                                </flux:modal.trigger>


                                @if($dog->invoice)
                                    <a href="{{route('admin.dog.invoice', ['dog' => $dog->id]) }}"  class="px-4 py-3 rounded-full bg-primary ">
                                            View Invoice
                                        </a>
                                @else
                                    <flux:modal.trigger name="invoice" xmlns:flux="http://www.w3.org/1999/html">
                                        <button  wire:click="invoice({{$dog->id}})" class="px-4 py-3 rounded-full bg-primary ">
                                            Generate Invoice
                                        </button>
                                    </flux:modal.trigger>
                                @endif
                            </div>


                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if ($dogs?->hasPages())
        <div class=" w-full px-4 py-4 border-t dark:border-white/10">
            <div class=" w-full items-center">

                <div>
                    {{ $dogs->links('vendor.pagination.tailwind') }}
                </div>
            </div>
        </div>
    @endif

    <x-modals.invoice />
    <x-modals.contract />
</div>
