<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="md:flex md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                {{ $campaign->name }}
            </h2>
        </div>
        <div class="mt-4 flex md:ml-4 md:mt-0">
            <div class="inline-flex rounded-md shadow">
                <x-button-link href="{{ route('admin.marketing-campaigns.edit', $campaign) }}" class="ml-3">
                    Edit Campaign
                </x-button-link>
            </div>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Campaign Details</h3>
                <div class="mt-5 border-t border-gray-200">
                    <dl class="divide-y divide-gray-200">
                        <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1 flex items-center text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium capitalize
                                    @switch($campaign->status)
                                        @case('active')
                                            text-emerald-500 bg-emerald-100/60
                                            @break
                                        @case('paused')
                                            text-yellow-500 bg-yellow-100/60
                                            @break
                                        @case('completed')
                                            text-gray-500 bg-gray-100/60
                                            @break
                                        @default
                                            text-blue-500 bg-blue-100/60
                                    @endswitch
                                ">
                                    {{ $campaign->status }}
                                </span>
                                <div class="ml-4">
                                    <x-dropdown>
                                        <x-slot name="trigger">
                                            <button type="button" class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700">
                                                Change Status
                                                <x-icon name="chevron-down" class="ml-2 h-4 w-4" />
                                            </button>
                                        </x-slot>

                                        <x-slot name="content">
                                            <x-dropdown-link wire:click="updateStatus('draft')" wire:loading.attr="disabled">
                                                Draft
                                            </x-dropdown-link>
                                            <x-dropdown-link wire:click="updateStatus('active')" wire:loading.attr="disabled">
                                                Active
                                            </x-dropdown-link>
                                            <x-dropdown-link wire:click="updateStatus('paused')" wire:loading.attr="disabled">
                                                Paused
                                            </x-dropdown-link>
                                            <x-dropdown-link wire:click="updateStatus('completed')" wire:loading.attr="disabled">
                                                Completed
                                            </x-dropdown-link>
                                        </x-slot>
                                    </x-dropdown>
                                </div>
                            </dd>
                        </div>

                        <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Duration</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                                {{ $campaign->start_date->format('M d, Y') }} - {{ $campaign->end_date->format('M d, Y') }}
                            </dd>
                        </div>

                        <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Budget</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                                ${{ number_format($campaign->budget, 2) }}
                            </dd>
                        </div>

                        <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Description</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                                {{ $campaign->description }}
                            </dd>
                        </div>

                        <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Target Audience</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                                {{ $campaign->target_audience }}
                            </dd>
                        </div>

                        <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Success Metrics</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                                {{ $campaign->success_metrics }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Campaign Assets</h3>
                <div class="mt-5 border-t border-gray-200">
                    <ul role="list" class="divide-y divide-gray-200">
                        @forelse($campaign->assets as $asset)
                            <li class="py-4 flex items-center justify-between">
                                <div class="flex items-center">
                                    <x-icon name="document" class="h-5 w-5 text-gray-400" />
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ $asset->name }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            {{ $asset->type }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-4">
                                    <a href="{{ $asset->url }}" target="_blank" class="text-blue-600 hover:text-blue-900">
                                        View
                                    </a>
                                    <button wire:click="deleteAsset({{ $asset->id }})" wire:loading.attr="disabled" type="button" class="text-red-600 hover:text-red-900">
                                        Delete
                                    </button>
                                </div>
                            </li>
                        @empty
                            <li class="py-4">
                                <p class="text-sm text-gray-500 text-center">
                                    No assets uploaded yet.
                                </p>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
