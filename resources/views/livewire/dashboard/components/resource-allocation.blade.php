<div>
    <div class="px-4 py-5 sm:px-6">
        <h3 class="text-lg font-medium leading-6 text-gray-900">Resource Allocation</h3>
        <p class="mt-1 max-w-2xl text-sm text-gray-500">Manage team resource allocation across campaigns</p>
    </div>

    <!-- Resource Allocation Form -->
    <div class="border-t border-gray-200 px-4 py-5 sm:p-6">
        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
            <div class="sm:col-span-3">
                <label for="resource" class="block text-sm font-medium text-gray-700">Resource</label>
                <select wire:model="selectedResource" id="resource" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="">Select a resource</option>
                    @foreach($resources as $resource)
                        <option value="{{ $resource['id'] }}">
                            {{ $resource['name'] }} ({{ $resource['role'] }}) - {{ $resource['available'] }}% available
                        </option>
                    @endforeach
                </select>
                @error('selectedResource') <span class="mt-2 text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="sm:col-span-3">
                <label for="campaign" class="block text-sm font-medium text-gray-700">Campaign</label>
                <select wire:model="selectedCampaign" id="campaign" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="">Select a campaign</option>
                    @foreach($campaigns as $campaign)
                        <option value="{{ $campaign['id'] }}">
                            {{ $campaign['name'] }} ({{ $campaign['resource_count'] }} resources)
                        </option>
                    @endforeach
                </select>
                @error('selectedCampaign') <span class="mt-2 text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="allocationType" class="block text-sm font-medium text-gray-700">Allocation Type</label>
                <select wire:model="allocationType" id="allocationType" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="percentage">Percentage</option>
                    <option value="hours">Hours per Week</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="allocationValue" class="block text-sm font-medium text-gray-700">
                    {{ $allocationType === 'percentage' ? 'Percentage' : 'Hours' }}
                </label>
                <div class="mt-1">
                    <input type="number" wire:model="allocationValue" id="allocationValue" 
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                           min="1" max="{{ $allocationType === 'percentage' ? '100' : '40' }}"
                           step="1">
                </div>
                @error('allocationValue') <span class="mt-2 text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-white">Action</label>
                <button type="button" wire:click="allocateResource"
                        class="mt-1 inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Allocate Resource
                </button>
            </div>
        </div>
    </div>

    <!-- Current Allocations -->
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="mt-8 flow-root">
            <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead>
                            <tr>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6 lg:pl-8">Resource</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Campaign</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Allocation</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Period</th>
                                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6 lg:pr-8">
                                    <span class="sr-only">Actions</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @foreach($resources as $resource)
                                @foreach($resource['current_allocations'] as $allocation)
                                    <tr>
                                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6 lg:pl-8">
                                            {{ $resource['name'] }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                            {{ $allocation['campaign_name'] }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                            {{ $allocation['percentage'] }}%
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                            {{ $allocation['start_date'] }} to {{ $allocation['end_date'] }}
                                        </td>
                                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6 lg:pr-8">
                                            <button type="button" wire:click="deallocateResource({{ $allocation['id'] }})"
                                                    class="text-red-600 hover:text-red-900">
                                                Remove
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
