<div class="bg-white shadow-sm rounded-lg">
    <div class="p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold text-gray-900">Team Activity Log</h2>
            <div class="flex space-x-4">
                <div class="flex items-center">
                    <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search activities..." class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <select wire:model.live="filter" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach($this->getFilterOptions() as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                <select wire:model.live="perPage" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="10">10 per page</option>
                    <option value="25">25 per page</option>
                    <option value="50">50 per page</option>
                    <option value="100">100 per page</option>
                </select>
            </div>
        </div>

        <div class="overflow-hidden">
            <div class="flow-root">
                <ul role="list" class="-mb-8">
                    @forelse($activities as $activity)
                        <li>
                            <div class="relative pb-8">
                                @if(!$loop->last)
                                    <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                @endif
                                <div class="relative flex space-x-3">
                                    <div>
                                        @switch(class_basename($activity->subject_type))
                                            @case('Campaign')
                                                <span class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center ring-8 ring-white">
                                                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                                                    </svg>
                                                </span>
                                                @break
                                            @case('Lead')
                                                <span class="h-8 w-8 rounded-full bg-green-500 flex items-center justify-center ring-8 ring-white">
                                                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                                    </svg>
                                                </span>
                                                @break
                                            @case('TeamMember')
                                                <span class="h-8 w-8 rounded-full bg-purple-500 flex items-center justify-center ring-8 ring-white">
                                                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                                    </svg>
                                                </span>
                                                @break
                                            @default
                                                <span class="h-8 w-8 rounded-full bg-gray-500 flex items-center justify-center ring-8 ring-white">
                                                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                                    </svg>
                                                </span>
                                        @endswitch
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="relative">
                                            <p class="text-sm text-gray-500">
                                                {{ $this->getActivityDescription($activity) }}
                                            </p>
                                            <div class="mt-1 flex items-center space-x-2 text-sm text-gray-400">
                                                <time datetime="{{ $activity->created_at->format('Y-m-d H:i:s') }}">
                                                    {{ $activity->created_at->diffForHumans() }}
                                                </time>
                                                @if($activity->causer)
                                                    <span>•</span>
                                                    <span>{{ $activity->causer->name }}</span>
                                                @endif
                                                @if($activity->properties->count() > 0)
                                                    <button type="button" @click="$dispatch('open-modal', 'activity-details-{{ $activity->id }}')" class="text-indigo-600 hover:text-indigo-900">
                                                        View Details
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if($activity->properties->count() > 0)
                                <x-modal name="activity-details-{{ $activity->id }}">
                                    <div class="p-6">
                                        <h3 class="text-lg font-medium text-gray-900">Activity Details</h3>
                                        <div class="mt-4">
                                            <pre class="mt-2 text-sm text-gray-500 whitespace-pre-wrap">{{ json_encode($activity->properties, JSON_PRETTY_PRINT) }}</pre>
                                        </div>
                                        <div class="mt-6 flex justify-end">
                                            <x-secondary-button @click="$dispatch('close')">
                                                Close
                                            </x-secondary-button>
                                        </div>
                                    </div>
                                </x-modal>
                            @endif
                        </li>
                    @empty
                        <li class="text-center py-4 text-gray-500">
                            No activities found.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="mt-6">
            {{ $activities->links() }}
        </div>
    </div>
</div>
