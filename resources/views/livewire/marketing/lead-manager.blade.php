<div class="space-y-6">
    <!-- Metrics -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
        <x-metric-card 
            title="{{ __('Total Leads') }}" 
            value="{{ number_format($metrics['total_leads']) }}" 
            icon="users" 
        />
        <x-metric-card 
            title="{{ __('Converted Leads') }}" 
            value="{{ number_format($metrics['converted_leads']) }}" 
            icon="check-circle"
            class="bg-green-50"
        />
        <x-metric-card 
            title="{{ __('Conversion Rate') }}" 
            value="{{ number_format($metrics['conversion_rate'], 1) }}%" 
            icon="chart-bar"
            class="{{ $metrics['conversion_rate'] > 20 ? 'bg-green-50' : 'bg-yellow-50' }}"
        />
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 sm:p-6 lg:p-8">
        <div class="space-y-4">
            <div class="flex flex-col sm:flex-row gap-4">
                <x-input 
                    wire:model.live.debounce.300ms="filters.search" 
                    type="search" 
                    placeholder="{{ __('Search leads...') }}"
                    class="sm:w-1/3"
                />

                <x-select wire:model.live="filters.campaign_id" class="sm:w-1/3">
                    <option value="">{{ __('All Campaigns') }}</option>
                    @foreach($campaigns as $campaign)
                        <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                    @endforeach
                </x-select>

                <x-date-range-picker wire:model.live="filters.dateRange" class="sm:w-1/3" />
            </div>

            <div class="flex flex-col sm:flex-row gap-4">
                <x-select wire:model.live="filters.status" class="sm:w-1/2">
                    <option value="">{{ __('All Statuses') }}</option>
                    <option value="new">{{ __('New') }}</option>
                    <option value="contacted">{{ __('Contacted') }}</option>
                    <option value="qualified">{{ __('Qualified') }}</option>
                    <option value="converted">{{ __('Converted') }}</option>
                    <option value="lost">{{ __('Lost') }}</option>
                </x-select>

                <x-select wire:model.live="filters.source" class="sm:w-1/2">
                    <option value="">{{ __('All Sources') }}</option>
                    @foreach($sources as $source)
                        <option value="{{ $source }}">{{ ucfirst($source) }}</option>
                    @endforeach
                </x-select>
            </div>
        </div>
    </div>

    <!-- Leads Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 sm:p-6 lg:p-8">
            <div class="sm:flex sm:items-center">
                <div class="sm:flex-auto">
                    <h2 class="text-xl font-semibold text-gray-900">{{ __('Leads') }}</h2>
                </div>
                <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none space-x-4">
                    <x-button wire:click="exportLeads" variant="secondary">
                        {{ __('Export') }}
                    </x-button>
                    <x-button wire:click="createLead">
                        {{ __('New Lead') }}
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
                                        {{ __('Contact') }}
                                    </th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                        {{ __('Campaign') }}
                                    </th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                        {{ __('Source') }}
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
                                @forelse($leads as $lead)
                                    <tr wire:key="lead-{{ $lead->id }}">
                                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm">
                                            <div class="font-medium text-gray-900">{{ $lead->name }}</div>
                                            <div class="text-gray-500">{{ $lead->created_at->format('M d, Y') }}</div>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                                            <div class="text-gray-900">{{ $lead->email }}</div>
                                            <div class="text-gray-500">{{ $lead->phone }}</div>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                            {{ $lead->campaign->name }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                            {{ ucfirst($lead->source) }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                                            <x-dropdown>
                                                <x-slot name="trigger">
                                                    <x-button variant="{{ $this->getStatusColor($lead->status) }}">
                                                        {{ ucfirst($lead->status) }}
                                                    </x-button>
                                                </x-slot>

                                                <x-slot name="content">
                                                    <x-dropdown-link wire:click="updateLeadStatus({{ $lead->id }}, 'new')">
                                                        {{ __('New') }}
                                                    </x-dropdown-link>
                                                    <x-dropdown-link wire:click="updateLeadStatus({{ $lead->id }}, 'contacted')">
                                                        {{ __('Contacted') }}
                                                    </x-dropdown-link>
                                                    <x-dropdown-link wire:click="updateLeadStatus({{ $lead->id }}, 'qualified')">
                                                        {{ __('Qualified') }}
                                                    </x-dropdown-link>
                                                    <x-dropdown-link wire:click="updateLeadStatus({{ $lead->id }}, 'converted')">
                                                        {{ __('Converted') }}
                                                    </x-dropdown-link>
                                                    <x-dropdown-link wire:click="updateLeadStatus({{ $lead->id }}, 'lost')">
                                                        {{ __('Lost') }}
                                                    </x-dropdown-link>
                                                </x-slot>
                                            </x-dropdown>
                                        </td>
                                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            <x-button wire:click="editLead({{ $lead->id }})">
                                                {{ __('Edit') }}
                                            </x-button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-3 py-4 text-sm text-gray-500 text-center">
                                            {{ __('No leads found') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                {{ $leads->links() }}
            </div>
        </div>
    </div>

    <!-- Lead Form Modal -->
    <x-modal name="lead-form" :show="false">
        <form wire:submit="saveLead" class="p-6">
            <h2 class="text-lg font-medium text-gray-900">
                {{ $editingLead?->exists ? __('Edit Lead') : __('Create Lead') }}
            </h2>

            <div class="mt-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <x-label for="name" value="{{ __('Name') }}" />
                        <x-input id="name" wire:model="editingLead.name" class="mt-1 block w-full" type="text" />
                        <x-input-error for="editingLead.name" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="email" value="{{ __('Email') }}" />
                        <x-input id="email" wire:model="editingLead.email" class="mt-1 block w-full" type="email" />
                        <x-input-error for="editingLead.email" class="mt-2" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <x-label for="phone" value="{{ __('Phone') }}" />
                        <x-input id="phone" wire:model="editingLead.phone" class="mt-1 block w-full" type="tel" />
                        <x-input-error for="editingLead.phone" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="source" value="{{ __('Source') }}" />
                        <x-input id="source" wire:model="editingLead.source" class="mt-1 block w-full" type="text" />
                        <x-input-error for="editingLead.source" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-label for="campaign" value="{{ __('Campaign') }}" />
                    <x-select id="campaign" wire:model="editingLead.campaign_id" class="mt-1 block w-full">
                        <option value="">{{ __('Select Campaign') }}</option>
                        @foreach($campaigns as $campaign)
                            <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error for="editingLead.campaign_id" class="mt-2" />
                </div>

                <div>
                    <x-label for="status" value="{{ __('Status') }}" />
                    <x-select id="status" wire:model="editingLead.status" class="mt-1 block w-full">
                        <option value="new">{{ __('New') }}</option>
                        <option value="contacted">{{ __('Contacted') }}</option>
                        <option value="qualified">{{ __('Qualified') }}</option>
                        <option value="converted">{{ __('Converted') }}</option>
                        <option value="lost">{{ __('Lost') }}</option>
                    </x-select>
                    <x-input-error for="editingLead.status" class="mt-2" />
                </div>

                <div>
                    <x-label for="notes" value="{{ __('Notes') }}" />
                    <x-textarea id="notes" wire:model="editingLead.notes" class="mt-1 block w-full" rows="3" />
                    <x-input-error for="editingLead.notes" class="mt-2" />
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

@push('scripts')
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('notify', ({ type, message }) => {
            // Implement your notification system here
            console.log(type, message);
        });
    });
</script>
@endpush
