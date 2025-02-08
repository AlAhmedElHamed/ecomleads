<div>
    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <x-form-section submit="save">
            <x-slot name="title">
                Create Budget
            </x-slot>

            <x-slot name="description">
                Set up a new budget for a campaign or ad set.
            </x-slot>

            <x-slot name="form">
                <!-- Budgetable Type -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="budgetableType" value="Item Type" />
                    <select id="budgetableType" wire:model="budgetableType" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Select Type</option>
                        @foreach($this->budgetableTypes as $type => $label)
                            <option value="{{ $type }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="budgetableType" class="mt-2" />
                </div>

                <!-- Budgetable Item -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="budgetableId" value="Item" />
                    <select id="budgetableId" wire:model="budgetableId" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Select Item</option>
                        @foreach($this->availableBudgetables as $item)
                            <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="budgetableId" class="mt-2" />
                </div>

                <!-- Amount -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="amount" value="Amount" />
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">
                                $
                            </span>
                        </div>
                        <x-input id="amount" type="number" step="0.01" class="block w-full pl-7" wire:model="amount" />
                    </div>
                    <x-input-error for="amount" class="mt-2" />
                </div>

                <!-- Currency -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="currency" value="Currency" />
                    <select id="currency" wire:model="currency" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="USD">USD</option>
                        <option value="EUR">EUR</option>
                        <option value="GBP">GBP</option>
                    </select>
                    <x-input-error for="currency" class="mt-2" />
                </div>

                <!-- Period -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="period" value="Period" />
                    <select id="period" wire:model="period" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="daily">Daily</option>
                        <option value="weekly">Weekly</option>
                        <option value="monthly">Monthly</option>
                        <option value="lifetime">Lifetime</option>
                    </select>
                    <x-input-error for="period" class="mt-2" />
                </div>

                <!-- Start Date -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="startDate" value="Start Date" />
                    <x-input id="startDate" type="date" class="mt-1 block w-full" wire:model="startDate" />
                    <x-input-error for="startDate" class="mt-2" />
                </div>

                <!-- End Date -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="endDate" value="End Date" />
                    <x-input id="endDate" type="date" class="mt-1 block w-full" wire:model="endDate" />
                    <x-input-error for="endDate" class="mt-2" />
                </div>

                <!-- Status -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="status" value="Status" />
                    <select id="status" wire:model="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="active">Active</option>
                        <option value="paused">Paused</option>
                    </select>
                    <x-input-error for="status" class="mt-2" />
                </div>
            </x-slot>

            <x-slot name="actions">
                <x-button>
                    Create Budget
                </x-button>
            </x-slot>
        </x-form-section>
    </div>
</div>
