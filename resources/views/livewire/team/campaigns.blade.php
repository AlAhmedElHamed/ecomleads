<div>
    <!-- Header -->
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Campaigns</h1>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                Manage your marketing campaigns across different platforms
            </p>
        </div>
        <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
            @can('createCampaign', $team)
                <button wire:click="$set('showCreateForm', true)" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                    <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    New Campaign
                </button>
            @endcan
        </div>
    </div>

    <!-- Filters -->
    <div class="mt-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex-1 max-w-sm">
            <label for="search" class="sr-only">Search</label>
            <div class="relative rounded-md shadow-sm">
                <input type="text" wire:model.live.debounce.300ms="search" class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 pr-10 focus:border-primary focus:ring-primary sm:text-sm" placeholder="Search campaigns...">
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                    <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="sm:w-48">
            <select wire:model.live="status" class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 focus:border-primary focus:ring-primary sm:text-sm">
                <option value="">All Status</option>
                @foreach($statuses as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="sm:w-48">
            <select wire:model.live="perPage" class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 focus:border-primary focus:ring-primary sm:text-sm">
                <option value="10">10 per page</option>
                <option value="25">25 per page</option>
                <option value="50">50 per page</option>
                <option value="100">100 per page</option>
            </select>
        </div>
    </div>

    <!-- Campaigns List -->
    <div class="mt-8 flex flex-col">
        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-300 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 dark:text-gray-100 sm:pl-6">
                                    <button wire:click="sortBy('name')" class="group inline-flex">
                                        Campaign
                                        @if($sortField === 'name')
                                            <span class="ml-2 flex-none rounded text-gray-400">
                                                @if($sortDirection === 'asc')
                                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd" />
                                                    </svg>
                                                @else
                                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                    </svg>
                                                @endif
                                            </span>
                                        @endif
                                    </button>
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">Platform</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">
                                    <button wire:click="sortBy('budget')" class="group inline-flex">
                                        Budget
                                        @if($sortField === 'budget')
                                            <span class="ml-2 flex-none rounded text-gray-400">
                                                @if($sortDirection === 'asc')
                                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd" />
                                                    </svg>
                                                @else
                                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                    </svg>
                                                @endif
                                            </span>
                                        @endif
                                    </button>
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">Status</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">
                                    <button wire:click="sortBy('start_date')" class="group inline-flex">
                                        Duration
                                        @if($sortField === 'start_date')
                                            <span class="ml-2 flex-none rounded text-gray-400">
                                                @if($sortDirection === 'asc')
                                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd" />
                                                    </svg>
                                                @else
                                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                    </svg>
                                                @endif
                                            </span>
                                        @endif
                                    </button>
                                </th>
                                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                    <span class="sr-only">Actions</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-900">
                            @forelse($campaigns as $campaign)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 dark:text-gray-100 sm:pl-6">
                                        <div>
                                            {{ $campaign->name }}
                                            @if($campaign->description)
                                                <p class="mt-1 text-gray-500 dark:text-gray-400">{{ Str::limit($campaign->description, 50) }}</p>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-400">
                                        {{ $platforms[$campaign->platform] ?? $campaign->platform }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-400">
                                        ${{ number_format($campaign->budget, 2) }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        <span class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 {{ 
                                            match($campaign->status) {
                                                'active' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                                'paused' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                                                'completed' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                                                default => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200'
                                            }
                                        }}">
                                            {{ $statuses[$campaign->status] ?? $campaign->status }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-400">
                                        {{ $campaign->start_date->format('M d, Y') }} - {{ $campaign->end_date->format('M d, Y') }}
                                    </td>
                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                        <div class="flex justify-end space-x-3">
                                            @can('updateCampaign', [$team, $campaign])
                                                <button wire:click="startEditing({{ $campaign->id }})" class="text-primary hover:text-primary/90">
                                                    Edit
                                                </button>
                                            @endcan
                                            @can('deleteCampaign', [$team, $campaign])
                                                <button wire:click="deleteCampaign({{ $campaign->id }})" wire:confirm="Are you sure you want to delete this campaign?" class="text-red-600 hover:text-red-900">
                                                    Delete
                                                </button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 text-center">
                                        No campaigns found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if($campaigns->hasPages())
        <div class="mt-6">
            {{ $campaigns->links() }}
        </div>
    @endif

    <!-- Create Campaign Modal -->
    <x-dialog-modal wire:model="showCreateForm">
        <x-slot name="title">
            Create New Campaign
        </x-slot>

        <x-slot name="content">
            <div class="space-y-6">
                <div>
                    <x-label for="newCampaign.name" value="Campaign Name" />
                    <x-input id="newCampaign.name" type="text" class="mt-1 block w-full" wire:model="newCampaign.name" />
                    <x-input-error for="newCampaign.name" class="mt-2" />
                </div>

                <div>
                    <x-label for="newCampaign.description" value="Description" />
                    <x-textarea id="newCampaign.description" class="mt-1 block w-full" wire:model="newCampaign.description" />
                    <x-input-error for="newCampaign.description" class="mt-2" />
                </div>

                <div>
                    <x-label for="newCampaign.platform" value="Platform" />
                    <x-select id="newCampaign.platform" class="mt-1 block w-full" wire:model="newCampaign.platform">
                        <option value="">Select Platform</option>
                        @foreach($platforms as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error for="newCampaign.platform" class="mt-2" />
                </div>

                <div>
                    <x-label for="newCampaign.budget" value="Budget" />
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 dark:text-gray-400 sm:text-sm">$</span>
                        </div>
                        <x-input id="newCampaign.budget" type="number" class="pl-7 block w-full" wire:model="newCampaign.budget" min="0" step="0.01" />
                    </div>
                    <x-input-error for="newCampaign.budget" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <x-label for="newCampaign.start_date" value="Start Date" />
                        <x-input id="newCampaign.start_date" type="date" class="mt-1 block w-full" wire:model="newCampaign.start_date" />
                        <x-input-error for="newCampaign.start_date" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="newCampaign.end_date" value="End Date" />
                        <x-input id="newCampaign.end_date" type="date" class="mt-1 block w-full" wire:model="newCampaign.end_date" />
                        <x-input-error for="newCampaign.end_date" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-label for="newCampaign.status" value="Status" />
                    <x-select id="newCampaign.status" class="mt-1 block w-full" wire:model="newCampaign.status">
                        @foreach($statuses as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error for="newCampaign.status" class="mt-2" />
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showCreateForm', false)" wire:loading.attr="disabled">
                Cancel
            </x-secondary-button>

            <x-button class="ml-3" wire:click="createCampaign" wire:loading.attr="disabled">
                Create Campaign
            </x-button>
        </x-slot>
    </x-dialog-modal>

    <!-- Edit Campaign Modal -->
    <x-dialog-modal wire:model="showEditForm">
        <x-slot name="title">
            Edit Campaign
        </x-slot>

        <x-slot name="content">
            <div class="space-y-6">
                <div>
                    <x-label for="editingCampaign.name" value="Campaign Name" />
                    <x-input id="editingCampaign.name" type="text" class="mt-1 block w-full" wire:model="editingCampaign.name" />
                    <x-input-error for="editingCampaign.name" class="mt-2" />
                </div>

                <div>
                    <x-label for="editingCampaign.description" value="Description" />
                    <x-textarea id="editingCampaign.description" class="mt-1 block w-full" wire:model="editingCampaign.description" />
                    <x-input-error for="editingCampaign.description" class="mt-2" />
                </div>

                <div>
                    <x-label for="editingCampaign.platform" value="Platform" />
                    <x-select id="editingCampaign.platform" class="mt-1 block w-full" wire:model="editingCampaign.platform">
                        <option value="">Select Platform</option>
                        @foreach($platforms as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error for="editingCampaign.platform" class="mt-2" />
                </div>

                <div>
                    <x-label for="editingCampaign.budget" value="Budget" />
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 dark:text-gray-400 sm:text-sm">$</span>
                        </div>
                        <x-input id="editingCampaign.budget" type="number" class="pl-7 block w-full" wire:model="editingCampaign.budget" min="0" step="0.01" />
                    </div>
                    <x-input-error for="editingCampaign.budget" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <x-label for="editingCampaign.start_date" value="Start Date" />
                        <x-input id="editingCampaign.start_date" type="date" class="mt-1 block w-full" wire:model="editingCampaign.start_date" />
                        <x-input-error for="editingCampaign.start_date" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="editingCampaign.end_date" value="End Date" />
                        <x-input id="editingCampaign.end_date" type="date" class="mt-1 block w-full" wire:model="editingCampaign.end_date" />
                        <x-input-error for="editingCampaign.end_date" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-label for="editingCampaign.status" value="Status" />
                    <x-select id="editingCampaign.status" class="mt-1 block w-full" wire:model="editingCampaign.status">
                        @foreach($statuses as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error for="editingCampaign.status" class="mt-2" />
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showEditForm', false)" wire:loading.attr="disabled">
                Cancel
            </x-secondary-button>

            <x-button class="ml-3" wire:click="updateCampaign" wire:loading.attr="disabled">
                Save Changes
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
