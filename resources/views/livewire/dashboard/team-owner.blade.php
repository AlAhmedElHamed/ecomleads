<div>
    <div class="md:flex md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">{{ $this->getTitle() }}</h2>
        </div>
        <div class="mt-4 flex md:ml-4 md:mt-0">
            <button type="button" wire:click="refresh" class="ml-3 inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M15.312 11.424a5.5 5.5 0 01-9.201 2.466l-.312-.311h2.433a.75.75 0 000-1.5H3.989a.75.75 0 00-.75.75v4.242a.75.75 0 001.5 0v-2.43l.31.31a7 7 0 0011.712-3.138.75.75 0 00-1.449-.39zm1.23-3.723a.75.75 0 00.219-.53V2.929a.75.75 0 00-1.5 0V5.36l-.31-.31A7 7 0 003.239 8.188a.75.75 0 101.448.389A5.5 5.5 0 0113.89 6.11l.311.31h-2.432a.75.75 0 000 1.5h4.243a.75.75 0 00.53-.219z" clip-rule="evenodd" />
                </svg>
                Refresh
            </button>
        </div>
    </div>

    <div class="mt-8">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($metrics as $key => $metric)
                <x-dashboard.metric-card 
                    :title="$metric['title']"
                    :value="$metric['value']"
                    :description="$metric['description'] ?? null"
                    :icon="$metric['icon'] ?? null"
                    :trend="$metric['trend'] ?? null"
                    :trend-color="$metric['trendColor'] ?? null"
                />
            @endforeach
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-4 lg:grid-cols-2">
        <!-- Team Members List -->
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Team Members</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Recent activity and performance</p>
            </div>
            <div class="border-t border-gray-200">
                <ul role="list" class="divide-y divide-gray-200">
                    @foreach($this->getTeam()->users()->limit(5)->get() as $member)
                        <li class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex min-w-0 items-center">
                                    <img class="h-10 w-10 flex-shrink-0 rounded-full" src="{{ $member->profile_photo_url }}" alt="">
                                    <div class="min-w-0 flex-1 px-4">
                                        <p class="truncate text-sm font-medium text-indigo-600">{{ $member->name }}</p>
                                        <p class="truncate text-sm text-gray-500">{{ $member->email }}</p>
                                    </div>
                                </div>
                                <div class="ml-4 flex-shrink-0">
                                    <div class="text-sm text-gray-900">{{ $member->role }}</div>
                                    <div class="text-sm text-gray-500">Last active: {{ $member->last_active_at?->diffForHumans() }}</div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="bg-gray-50 px-4 py-4 sm:px-6">
                    <a href="{{ route('team.members') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">View all members<span class="sr-only">, active</span></a>
                </div>
            </div>
        </div>

        <!-- Recent Campaigns -->
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Recent Campaigns</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Performance metrics and status</p>
            </div>
            <div class="border-t border-gray-200">
                <ul role="list" class="divide-y divide-gray-200">
                    @foreach($this->getTeam()->campaigns()->latest()->limit(5)->get() as $campaign)
                        <li class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex min-w-0 flex-1 items-center">
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-indigo-600">{{ $campaign->name }}</p>
                                        <p class="truncate text-sm text-gray-500">Budget: ${{ number_format($campaign->budget, 2) }}</p>
                                    </div>
                                </div>
                                <div class="ml-4 flex-shrink-0">
                                    <span @class([
                                        'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                        'bg-green-100 text-green-800' => $campaign->status === 'active',
                                        'bg-yellow-100 text-yellow-800' => $campaign->status === 'paused',
                                        'bg-red-100 text-red-800' => $campaign->status === 'ended'
                                    ])>
                                        {{ ucfirst($campaign->status) }}
                                    </span>
                                    <div class="mt-1 text-sm text-gray-500">ROI: {{ $campaign->roi }}%</div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="bg-gray-50 px-4 py-4 sm:px-6">
                    <a href="{{ route('team.campaigns') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">View all campaigns<span class="sr-only">, completed</span></a>
                </div>
            </div>
        </div>
    </div>
</div>
