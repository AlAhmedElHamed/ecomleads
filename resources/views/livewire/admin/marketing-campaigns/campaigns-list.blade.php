<div>
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-x-3">
                <h2 class="text-lg font-medium text-gray-800">Marketing Campaigns</h2>
                <span class="px-3 py-1 text-xs text-blue-600 bg-blue-100 rounded-full">{{ $campaigns->total() }} campaigns</span>
            </div>
            <p class="mt-1 text-sm text-gray-500">Manage your marketing campaigns and track their performance.</p>
        </div>

        <div class="flex items-center mt-4 gap-x-3">
            <x-button-link href="{{ route('admin.marketing-campaigns.create') }}">
                <x-icon name="plus" class="w-5 h-5" />
                Add Campaign
            </x-button-link>
        </div>
    </div>

    <div class="mt-6 md:flex md:items-center md:justify-between">
        <div class="inline-flex overflow-hidden bg-white border divide-x rounded-lg rtl:flex-row-reverse">
            @php
                $statuses = ['draft', 'active', 'paused', 'completed'];
            @endphp
            
            <button wire:click="$set('status', '')" class="px-5 py-2 text-xs font-medium transition-colors duration-200 {{ empty($status) ? 'text-white bg-blue-500' : 'text-gray-600 hover:bg-gray-100' }}">
                All
            </button>

            @foreach($statuses as $statusOption)
                <button wire:click="$set('status', '{{ $statusOption }}')" class="px-5 py-2 text-xs font-medium transition-colors duration-200 capitalize {{ $status === $statusOption ? 'text-white bg-blue-500' : 'text-gray-600 hover:bg-gray-100' }}">
                    {{ $statusOption }}
                </button>
            @endforeach
        </div>

        <div class="relative flex items-center mt-4 md:mt-0">
            <span class="absolute">
                <x-icon name="search" class="w-5 h-5 mx-3 text-gray-400" />
            </span>

            <x-input type="text" placeholder="Search campaigns..." wire:model.live.debounce.300ms="search" class="pl-10" />
        </div>
    </div>

    <div class="flex flex-col mt-6">
        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                <div class="overflow-hidden border border-gray-200 md:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="py-3.5 px-4 text-sm font-normal text-left rtl:text-right text-gray-500">
                                    <button wire:click="sortBy('name')" class="flex items-center gap-x-3 focus:outline-none">
                                        <span>Campaign</span>
                                        @if($sortField === 'name')
                                            <x-icon name="{{ $sortDirection === 'asc' ? 'chevron-up' : 'chevron-down' }}" class="w-4 h-4" />
                                        @endif
                                    </button>
                                </th>

                                <th scope="col" class="px-4 py-3.5 text-sm font-normal text-left rtl:text-right text-gray-500">
                                    Status
                                </th>

                                <th scope="col" class="px-4 py-3.5 text-sm font-normal text-left rtl:text-right text-gray-500">
                                    <button wire:click="sortBy('start_date')" class="flex items-center gap-x-3 focus:outline-none">
                                        <span>Start Date</span>
                                        @if($sortField === 'start_date')
                                            <x-icon name="{{ $sortDirection === 'asc' ? 'chevron-up' : 'chevron-down' }}" class="w-4 h-4" />
                                        @endif
                                    </button>
                                </th>

                                <th scope="col" class="px-4 py-3.5 text-sm font-normal text-left rtl:text-right text-gray-500">
                                    <button wire:click="sortBy('budget')" class="flex items-center gap-x-3 focus:outline-none">
                                        <span>Budget</span>
                                        @if($sortField === 'budget')
                                            <x-icon name="{{ $sortDirection === 'asc' ? 'chevron-up' : 'chevron-down' }}" class="w-4 h-4" />
                                        @endif
                                    </button>
                                </th>

                                <th scope="col" class="relative py-3.5 px-4">
                                    <span class="sr-only">Actions</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($campaigns as $campaign)
                                <tr>
                                    <td class="px-4 py-4 text-sm font-medium text-gray-700 whitespace-nowrap">
                                        <div class="inline-flex items-center gap-x-3">
                                            <div>
                                                <h2 class="font-medium text-gray-800">{{ $campaign->name }}</h2>
                                                <p class="text-sm font-normal text-gray-600">{{ Str::limit($campaign->description, 50) }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-sm font-medium text-gray-700 whitespace-nowrap">
                                        <div class="inline-flex items-center px-3 py-1 rounded-full gap-x-2 capitalize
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
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-500 whitespace-nowrap">
                                        {{ $campaign->start_date->format('M d, Y') }}
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-500 whitespace-nowrap">
                                        ${{ number_format($campaign->budget, 2) }}
                                    </td>
                                    <td class="px-4 py-4 text-sm whitespace-nowrap">
                                        <div class="flex items-center gap-x-6">
                                            <a href="{{ route('admin.marketing-campaigns.show', $campaign) }}" class="text-blue-500 transition-colors duration-200 hover:text-blue-700 focus:outline-none">
                                                View
                                            </a>
                                            <a href="{{ route('admin.marketing-campaigns.edit', $campaign) }}" class="text-gray-500 transition-colors duration-200 hover:text-yellow-500 focus:outline-none">
                                                Edit
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-sm text-center text-gray-500">
                                        No campaigns found.
                                        <a href="{{ route('admin.marketing-campaigns.create') }}" class="text-blue-500 hover:underline">Create one now</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6">
        {{ $campaigns->links() }}
    </div>
</div>
