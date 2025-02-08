<div class="space-y-6">
    <!-- Metrics -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
        <x-metric-card 
            title="{{ __('Total Budget') }}" 
            value="{{ number_format($metrics['total_budget'], 2) }}" 
            icon="currency-dollar" 
        />
        <x-metric-card 
            title="{{ __('Active Campaigns') }}" 
            value="{{ $metrics['active_campaigns'] }}" 
            icon="chart-bar" 
        />
        <x-metric-card 
            title="{{ __('Total Leads') }}" 
            value="{{ number_format($metrics['total_leads']) }}" 
            icon="users" 
        />
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 sm:p-6 lg:p-8">
        <div class="flex flex-col sm:flex-row gap-4">
            <x-select wire:model.live="filters.status">
                <option value="">{{ __('All Statuses') }}</option>
                <option value="draft">{{ __('Draft') }}</option>
                <option value="active">{{ __('Active') }}</option>
                <option value="paused">{{ __('Paused') }}</option>
                <option value="completed">{{ __('Completed') }}</option>
            </x-select>

            <x-select wire:model.live="filters.platform">
                <option value="">{{ __('All Platforms') }}</option>
                <option value="facebook">{{ __('Facebook') }}</option>
                <option value="instagram">{{ __('Instagram') }}</option>
                <option value="tiktok">{{ __('TikTok') }}</option>
            </x-select>

            <x-date-range-picker wire:model.live="filters.dateRange" />
        </div>
    </div>

    <!-- Campaigns Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 sm:p-6 lg:p-8">
            <div class="sm:flex sm:items-center">
                <div class="sm:flex-auto">
                    <h2 class="text-xl font-semibold text-gray-900">{{ __('Campaigns') }}</h2>
                </div>
                <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
                    <x-button wire:click="createCampaign">
                        {{ __('New Campaign') }}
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
                                        {{ __('Name') }}
                                    </th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                        {{ __('Platform') }}
                                    </th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                        {{ __('Budget') }}
                                    </th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                        {{ __('Leads') }}
                                    </th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                        {{ __('Status') }}
                                    </th>
                                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                        <span class="sr-only">{{ __('Actions') }}</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($campaigns as $campaign)
                                    <tr wire:key="campaign-{{ $campaign->id }}">
                                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900">
                                            {{ $campaign->name }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                            {{ ucfirst($campaign->platform) }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                            {{ number_format($campaign->budget_logs_sum_amount ?? 0, 2) }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                            {{ number_format($campaign->leads_count) }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                                            <x-status-badge :status="$campaign->status" />
                                        </td>
                                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            <div class="flex justify-end gap-2">
                                                <x-button 
                                                    wire:click="toggleCampaignStatus({{ $campaign->id }})"
                                                    variant="{{ $campaign->status === 'active' ? 'warning' : 'success' }}"
                                                >
                                                    {{ $campaign->status === 'active' ? __('Pause') : __('Activate') }}
                                                </x-button>
                                                <x-button wire:click="editCampaign({{ $campaign->id }})">
                                                    {{ __('Edit') }}
                                                </x-button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-3 py-4 text-sm text-gray-500 text-center">
                                            {{ __('No campaigns found') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                {{ $campaigns->links() }}
            </div>
        </div>
    </div>

    <!-- Campaign Form Modal -->
    <x-modal name="campaign-form" :show="false">
        <form wire:submit="saveCampaign" class="p-6">
            <h2 class="text-lg font-medium text-gray-900">
                {{ $editingCampaign?->exists ? __('Edit Campaign') : __('Create Campaign') }}
            </h2>

            <div class="mt-6 space-y-6">
                <div>
                    <x-label for="name" value="{{ __('Name') }}" />
                    <x-input id="name" wire:model="editingCampaign.name" class="mt-1 block w-full" type="text" />
                    <x-input-error for="editingCampaign.name" class="mt-2" />
                </div>

                <div>
                    <x-label for="platform" value="{{ __('Platform') }}" />
                    <x-select id="platform" wire:model="editingCampaign.platform" class="mt-1 block w-full">
                        <option value="">{{ __('Select Platform') }}</option>
                        <option value="facebook">{{ __('Facebook') }}</option>
                        <option value="instagram">{{ __('Instagram') }}</option>
                        <option value="tiktok">{{ __('TikTok') }}</option>
                    </x-select>
                    <x-input-error for="editingCampaign.platform" class="mt-2" />
                </div>

                <div>
                    <x-label for="budget" value="{{ __('Budget') }}" />
                    <x-input id="budget" wire:model="editingCampaign.budget" class="mt-1 block w-full" type="number" step="0.01" />
                    <x-input-error for="editingCampaign.budget" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <x-label for="start_date" value="{{ __('Start Date') }}" />
                        <x-input id="start_date" wire:model="editingCampaign.start_date" class="mt-1 block w-full" type="date" />
                        <x-input-error for="editingCampaign.start_date" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="end_date" value="{{ __('End Date') }}" />
                        <x-input id="end_date" wire:model="editingCampaign.end_date" class="mt-1 block w-full" type="date" />
                        <x-input-error for="editingCampaign.end_date" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-label for="status" value="{{ __('Status') }}" />
                    <x-select id="status" wire:model="editingCampaign.status" class="mt-1 block w-full">
                        <option value="draft">{{ __('Draft') }}</option>
                        <option value="active">{{ __('Active') }}</option>
                        <option value="paused">{{ __('Paused') }}</option>
                        <option value="completed">{{ __('Completed') }}</option>
                    </x-select>
                    <x-input-error for="editingCampaign.status" class="mt-2" />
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
