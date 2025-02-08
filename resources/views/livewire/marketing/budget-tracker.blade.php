<div class="space-y-6">
    <!-- Metrics -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
        <x-metric-card 
            title="{{ __('Total Budget') }}" 
            value="{{ number_format($metrics['total_budget'], 2) }}" 
            icon="currency-dollar" 
        />
        <x-metric-card 
            title="{{ __('Total Spent') }}" 
            value="{{ number_format($metrics['total_spent'], 2) }}" 
            icon="chart-bar"
            class="{{ $metrics['total_spent'] > $metrics['total_budget'] ? 'bg-red-50' : '' }}"
        />
        <x-metric-card 
            title="{{ __('Remaining Budget') }}" 
            value="{{ number_format($metrics['remaining_budget'], 2) }}" 
            icon="cash"
            class="{{ $metrics['remaining_budget'] < 0 ? 'bg-red-50' : 'bg-green-50' }}"
        />
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 sm:p-6 lg:p-8">
        <div class="flex flex-col sm:flex-row gap-4">
            <x-select wire:model.live="filters.campaign_id" class="sm:w-1/3">
                <option value="">{{ __('All Campaigns') }}</option>
                @foreach($campaigns as $campaign)
                    <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                @endforeach
            </x-select>

            <x-select wire:model.live="filters.type" class="sm:w-1/3">
                <option value="">{{ __('All Types') }}</option>
                <option value="allocation">{{ __('Allocation') }}</option>
                <option value="expense">{{ __('Expense') }}</option>
                <option value="adjustment">{{ __('Adjustment') }}</option>
            </x-select>

            <x-date-range-picker wire:model.live="filters.dateRange" class="sm:w-1/3" />
        </div>
    </div>

    <!-- Budget Logs Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 sm:p-6 lg:p-8">
            <div class="sm:flex sm:items-center">
                <div class="sm:flex-auto">
                    <h2 class="text-xl font-semibold text-gray-900">{{ __('Budget Logs') }}</h2>
                </div>
                <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
                    <x-button wire:click="createLog">
                        {{ __('New Log Entry') }}
                    </x-button>
                </div>
            </div>
            
            <div class="mt-8 flow-root">
                <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="inline-block min-w-full py-2 align-middle">
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead>
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900">
                                        {{ __('Date') }}
                                    </th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                        {{ __('Campaign') }}
                                    </th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                        {{ __('Type') }}
                                    </th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                        {{ __('Amount') }}
                                    </th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                        {{ __('Description') }}
                                    </th>
                                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                        <span class="sr-only">{{ __('Actions') }}</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($logs as $log)
                                    <tr wire:key="log-{{ $log->id }}">
                                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-900">
                                            {{ $log->date->format('Y-m-d') }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                            {{ $log->campaign->name }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                                            <x-badge :type="$log->type === 'expense' ? 'danger' : 'success'">
                                                {{ ucfirst($log->type) }}
                                            </x-badge>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm {{ $log->type === 'expense' ? 'text-red-600' : 'text-green-600' }}">
                                            {{ $log->type === 'expense' ? '-' : '+' }}{{ number_format($log->amount, 2) }}
                                        </td>
                                        <td class="px-3 py-4 text-sm text-gray-500 max-w-xs truncate">
                                            {{ $log->description }}
                                        </td>
                                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            <x-button wire:click="editLog({{ $log->id }})">
                                                {{ __('Edit') }}
                                            </x-button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-3 py-4 text-sm text-gray-500 text-center">
                                            {{ __('No budget logs found') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                {{ $logs->links() }}
            </div>
        </div>
    </div>

    <!-- Budget Log Form Modal -->
    <x-modal name="budget-log-form" :show="false">
        <form wire:submit="saveLog" class="p-6">
            <h2 class="text-lg font-medium text-gray-900">
                {{ $editingLog?->exists ? __('Edit Budget Log') : __('Create Budget Log') }}
            </h2>

            <div class="mt-6 space-y-6">
                <div>
                    <x-label for="campaign" value="{{ __('Campaign') }}" />
                    <x-select id="campaign" wire:model="editingLog.campaign_id" class="mt-1 block w-full">
                        <option value="">{{ __('Select Campaign') }}</option>
                        @foreach($campaigns as $campaign)
                            <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error for="editingLog.campaign_id" class="mt-2" />
                </div>

                <div>
                    <x-label for="type" value="{{ __('Type') }}" />
                    <x-select id="type" wire:model="editingLog.type" class="mt-1 block w-full">
                        <option value="">{{ __('Select Type') }}</option>
                        <option value="allocation">{{ __('Allocation') }}</option>
                        <option value="expense">{{ __('Expense') }}</option>
                        <option value="adjustment">{{ __('Adjustment') }}</option>
                    </x-select>
                    <x-input-error for="editingLog.type" class="mt-2" />
                </div>

                <div>
                    <x-label for="amount" value="{{ __('Amount') }}" />
                    <x-input id="amount" wire:model="editingLog.amount" class="mt-1 block w-full" type="number" step="0.01" />
                    <x-input-error for="editingLog.amount" class="mt-2" />
                </div>

                <div>
                    <x-label for="date" value="{{ __('Date') }}" />
                    <x-input id="date" wire:model="editingLog.date" class="mt-1 block w-full" type="date" />
                    <x-input-error for="editingLog.date" class="mt-2" />
                </div>

                <div>
                    <x-label for="description" value="{{ __('Description') }}" />
                    <x-textarea id="description" wire:model="editingLog.description" class="mt-1 block w-full" rows="3" />
                    <x-input-error for="editingLog.description" class="mt-2" />
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-x-4">
                <x-button type="button" variant="secondary" x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-button>
                <x-button type="submit">
                    {{ __('Save') }}
                </x-button>
            </div>
        </form>
    </x-modal>
</div>
